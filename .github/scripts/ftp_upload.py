
import os
import ssl
import time
from pathlib import Path, PurePosixPath
from ftplib import FTP_TLS, error_perm, all_errors

ROOT = Path(__file__).resolve().parents[2]

UPLOAD_DIRS = [
    "app",
    "bootstrap",
    "config",
    "database",
    "resources",
    "routes",
    "public",
]

ROOT_FILES = [
    "artisan",
    "composer.json",
    "composer.lock",
]

EXCLUDED_DIRS = {
    "bootstrap/cache",
    "public/storage",
}

MAX_RETRIES = 3


def collect_files():
    files = []

    for name in ROOT_FILES:
        path = ROOT / name
        if path.is_file():
            files.append(path)

    for folder in UPLOAD_DIRS:
        base = ROOT / folder

        if not base.is_dir():
            raise RuntimeError(f"Folder tidak ditemukan: {folder}")

        for current, dirs, filenames in os.walk(
            base, topdown=True, followlinks=False
        ):
            current_path = Path(current)

            dirs[:] = [
                d for d in dirs
                if not (current_path / d).is_symlink()
                and (current_path / d).relative_to(ROOT).as_posix()
                not in EXCLUDED_DIRS
                and d not in {".git", "node_modules", "vendor"}
            ]

            for filename in filenames:
                path = current_path / filename

                if path.is_symlink():
                    continue

                if filename == ".htaccess":
                    continue

                if filename == ".env" or filename.startswith(".env."):
                    continue

                files.append(path)

    # Upload autoload Composer saja, bukan seluruh vendor.
    vendor_autoload = ROOT / "vendor" / "autoload.php"

    if not vendor_autoload.is_file():
        raise RuntimeError(
            "vendor/autoload.php tidak ditemukan. "
            "Jalankan composer install terlebih dahulu."
        )

    files.append(vendor_autoload)

    composer_dir = ROOT / "vendor" / "composer"

    autoload_files = list(composer_dir.glob("autoload_*.php"))

    if not autoload_files:
        raise RuntimeError(
            "File autoload Composer tidak ditemukan."
        )

    files.extend(
        path for path in autoload_files
        if path.is_file() and not path.is_symlink()
    )

    return sorted(
        set(files),
        key=lambda p: p.relative_to(ROOT).as_posix()
    )


def connect_ftp(host, port, username, password):
    ftp = FTP_TLS(
        context=ssl.create_default_context(),
        timeout=90
    )

    ftp.connect(host, port)
    ftp.auth()
    ftp.login(username, password)
    ftp.prot_p()
    ftp.set_pasv(True)

    ftp.cwd("/")
    ftp.cwd("htdocs")

    return ftp


def close_ftp(ftp):
    if ftp is not None:
        try:
            ftp.close()
        except Exception:
            pass


def prepare_remote_directory(ftp, remote):
    ftp.cwd("/")
    ftp.cwd("htdocs")

    for part in remote.parent.parts:
        if part in ("", "."):
            continue

        try:
            ftp.cwd(part)
        except error_perm:
            ftp.mkd(part)
            ftp.cwd(part)



def upload_file(ftp, path, host, port, username, password):
    relative = path.relative_to(ROOT).as_posix()
    remote = PurePosixPath(relative)

    last_error = None

    for attempt in range(1, MAX_RETRIES + 1):
        try:
            if ftp is None:
                ftp = connect_ftp(
                    host, port, username, password
                )

            prepare_remote_directory(ftp, remote)

            with path.open("rb") as file:
                ftp.storbinary(
                    f"STOR {remote.name}",
                    file,
                    blocksize=64 * 1024
                )

            print("UPLOADED:", relative)
            return ftp

        except all_errors as error:
            last_error = error

            print(
                f"UPLOAD FAILED ({attempt}/{MAX_RETRIES}): "
                f"{relative} - {error}"
            )

            close_ftp(ftp)
            ftp = None

            if attempt < MAX_RETRIES:
                delay = attempt * 5
                print(f"Reconnect dalam {delay} detik...")
                time.sleep(delay)

    raise RuntimeError(
        f"Gagal mengunggah setelah {MAX_RETRIES} percobaan: "
        f"{relative}"
    ) from last_error



def main():
    host = os.environ["FTP_HOST"]
    username = os.environ["FTP_USERNAME"]
    password = os.environ["FTP_PASSWORD"]
    port = int(os.environ.get("FTP_PORT", "21"))

    dry_run = os.environ.get(
        "FTP_DRY_RUN", "true"
    ).strip().lower() in {"true", "1", "yes"}

    if not username or not password:
        raise RuntimeError("FTP credentials belum tersedia.")

    files = collect_files()

    if not (ROOT / "public/build/manifest.json").is_file():
        raise RuntimeError("Hasil build Vite tidak ditemukan.")

    print("Files prepared:", len(files))

    if dry_run:
        print("\nDRY RUN - NO FILES WILL BE UPLOADED")

        for path in files:
            print(
                "WOULD UPLOAD:",
                path.relative_to(ROOT).as_posix()
            )

        print("\nDry run completed.")
        return

    ftp = None
    uploaded = 0

    try:
        ftp = connect_ftp(
            host, port, username, password
        )

        print("FTP connection successful!")
        print("Target directory:", ftp.pwd())

        for index, path in enumerate(files, start=1):
            print(f"\n[{index}/{len(files)}]")

            ftp = upload_file(
                ftp,
                path,
                host,
                port,
                username,
                password
            )

            uploaded += 1

        print(
            f"\nDeployment finished: "
            f"{uploaded} files uploaded."
        )

    finally:
        close_ftp(ftp)


if __name__ == "__main__":
    main()
