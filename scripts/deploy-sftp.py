"""Upload tracked theme/plugin files without deleting remote-only files."""

import os
import posixpath
import stat
import subprocess
import tempfile
from pathlib import Path

import paramiko


def deploy():
    names = (
        "WPE_SFTP_HOST", "WPE_SFTP_USERNAME", "WPE_SFTP_PASSWORD",
        "WPE_SFTP_KNOWN_HOSTS", "WPE_WP_CONTENT_PATH",
    )
    missing = [name for name in names if not os.environ.get(name)]
    if missing:
        raise SystemExit("Missing GitHub Actions secrets: " + ", ".join(missing))

    root = os.environ["WPE_WP_CONTENT_PATH"].rstrip("/")
    if not root.startswith("/") or posixpath.basename(root) != "wp-content" or ".." in root.split("/"):
        raise SystemExit("WPE_WP_CONTENT_PATH must be an absolute path ending in /wp-content")

    os.chdir(Path(__file__).resolve().parents[1])
    tracked = subprocess.check_output(
        ["git", "ls-files", "-z", "--", "themes/", "plugins/"]
    ).decode().split("\0")
    files = [Path(name) for name in tracked if name and Path(name).name != ".gitkeep"]
    for file in files:
        if file.is_symlink() or not file.is_file():
            raise SystemExit(f"Refusing to upload non-regular file: {file}")

    with tempfile.NamedTemporaryFile(mode="w+", encoding="utf-8") as known_hosts:
        known_hosts.write(os.environ["WPE_SFTP_KNOWN_HOSTS"] + "\n")
        known_hosts.flush()
        with paramiko.SSHClient() as client:
            client.load_host_keys(known_hosts.name)
            client.set_missing_host_key_policy(paramiko.RejectPolicy())
            client.connect(
                hostname=os.environ["WPE_SFTP_HOST"], port=2222,
                username=os.environ["WPE_SFTP_USERNAME"],
                password=os.environ["WPE_SFTP_PASSWORD"],
                look_for_keys=False, allow_agent=False,
                timeout=30, auth_timeout=30, banner_timeout=30,
            )
            with client.open_sftp() as sftp:
                sftp.get_channel().settimeout(60)
                # Require existing WP directories to catch incorrect destination paths.
                directories = {root, root + "/themes", root + "/plugins"}
                for directory in directories:
                    if not stat.S_ISDIR(sftp.lstat(directory).st_mode):
                        raise RuntimeError(f"Destination is not a directory: {directory}")

                def ensure_directory(directory):
                    if directory in directories:
                        return
                    ensure_directory(posixpath.dirname(directory))
                    try:
                        mode = sftp.lstat(directory).st_mode
                    except FileNotFoundError:
                        sftp.mkdir(directory)
                    else:
                        if not stat.S_ISDIR(mode):
                            raise RuntimeError(f"Destination is not a directory: {directory}")
                    directories.add(directory)

                for file in files:
                    target = posixpath.join(root, file.as_posix())
                    ensure_directory(posixpath.dirname(target))
                    try:
                        mode = sftp.lstat(target).st_mode
                    except FileNotFoundError:
                        pass
                    else:
                        if not stat.S_ISREG(mode):
                            raise RuntimeError(f"Destination is not a regular file: {target}")
                    sftp.put(str(file), target, confirm=True)
                print(f"Uploaded {len(files)} files to staging themes/plugins; no remote files deleted.")


if __name__ == "__main__":
    deploy()
