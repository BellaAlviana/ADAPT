import argparse
import re
from pathlib import Path

import numpy as np
import pymupdf
from rapidocr_onnxruntime import RapidOCR


def relevant_pages(document, path):
    if not re.search(r"omg.*uml|uml.*omg", path.stem, re.IGNORECASE):
        return range(len(document))

    outline = document.get_toc()
    chapters = [
        (page, title)
        for level, title, page in outline
        if level == 1 and re.match(r"1[56]\s+(Activities|Actions)\b", title, re.IGNORECASE)
    ]
    if len(chapters) < 2:
        raise ValueError("Tidak menemukan bab Activities dan Actions di daftar isi OMG UML.")

    selected = []
    for index, (start_page, title) in enumerate(chapters):
        next_page = chapters[index + 1][0] if index + 1 < len(chapters) else len(document) + 1
        end_page = next_page - 1
        if re.match(r"16\s+Actions\b", title, re.IGNORECASE):
            metamodel_pages = [
                page
                for level, heading, page in outline
                if level > 1 and re.match(r"16\.14\b", heading)
            ]
            if metamodel_pages:
                end_page = min(end_page, min(metamodel_pages) - 1)
        selected.extend(range(start_page - 1, min(end_page, len(document))))

    return selected


def recognize_page(page, engine):
    pixmap = page.get_pixmap(matrix=pymupdf.Matrix(2, 2), alpha=False)
    image = np.frombuffer(pixmap.samples, dtype=np.uint8).reshape(
        pixmap.height, pixmap.width, pixmap.n
    )
    results, _ = engine(image)
    lines = []
    for box, text, _ in results or []:
        lines.append((min(point[1] for point in box), min(point[0] for point in box), text))
    lines.sort(key=lambda line: (round(line[0] / 12), line[1]))
    return "\n".join(text for _, _, text in lines)


def main():
    parser = argparse.ArgumentParser(
        description="Ekstrak PDF Activity Diagram dengan OCR lokal bila PDF tidak memiliki text layer."
    )
    parser.add_argument("pdf", nargs="+", type=Path)
    parser.add_argument(
        "--output",
        type=Path,
        default=Path("storage/app/private/rag/sources"),
        help="Folder privat untuk hasil teks sementara.",
    )
    args = parser.parse_args()
    args.output.mkdir(parents=True, exist_ok=True)

    engine = None
    for source in args.pdf:
        if not source.is_file():
            raise FileNotFoundError(f"PDF sumber tidak ditemukan: {source}")

        document = pymupdf.open(source)
        parts = []
        for page_index in relevant_pages(document, source):
            page = document[page_index]
            text = page.get_text("text").strip()
            if len(text) < 40:
                if engine is None:
                    engine = RapidOCR()
                text = recognize_page(page, engine)
            parts.append(f"=== PAGE {page_index + 1} ===\n{text}")

        safe_name = re.sub(r"[^A-Za-z0-9._-]+", "_", source.stem)
        target = args.output / f"{safe_name}.txt"
        target.write_text("\n\n".join(parts), encoding="utf-8")
        print(f"{source.name}: {len(parts)} halaman -> {target}")


if __name__ == "__main__":
    main()
