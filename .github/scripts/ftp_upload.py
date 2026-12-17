
import os
import ssl
from pathlib import Path, PurePosixPath
from ftplib import FTP_TLS, error_perm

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

# Semua .htaccess dipertahankan di hosting.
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
                relative = path.relative_to(ROOT).as_posix()

                if path.is_symlink():
                    continue

                if filename == ".htaccess":
                    continue

                if filename == ".env" or filename.startswith(".env."):
                    continue

                files.append(path)

    return sorted(
        files,
        key=lambda p: p.relative_to(ROOT).as_posix()
    )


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

    ftp = FTP_TLS(
        context=ssl.create_default_context(),
        timeout=60
    )

    try:
        ftp.connect(host, port)
        ftp.auth()
        ftp.login(username, password)
        ftp.prot_p()
        ftp.set_pasv(True)

        ftp.cwd("/")
        ftp.cwd("htdocs")

        print("FTP connection successful!")
        print("Target directory:", ftp.pwd())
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

        uploaded = 0

        for path in files:
            relative = path.relative_to(ROOT).as_posix()
            remote = PurePosixPath(relative)

            # Selalu kembali ke htdocs sebelum berpindah folder.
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

            with path.open("rb") as file:
                ftp.storbinary(
                    f"STOR {remote.name}",
                    file
                )

            uploaded += 1
            print("UPLOADED:", relative)

        print(f"\nDeployment finished: {uploaded} files uploaded.")

    finally:
        try:
            ftp.quit()
        except Exception:
            ftp.close()


if __name__ == "__main__":
    main()
