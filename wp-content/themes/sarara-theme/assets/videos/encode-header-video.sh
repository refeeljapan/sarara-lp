#!/usr/bin/env bash
# header_video.mp4 を軽量化（音声削除・libx264・CRF28）して header-bg.mp4 を生成する。
# 使用例: このディレクトリで bash encode-header-video.sh
# ffmpeg が未インストールの場合: brew install ffmpeg

set -euo pipefail
DIR="$(cd "$(dirname "$0")" && pwd)"
IN="${DIR}/header_video.mp4"
OUT="${DIR}/header-bg.mp4"

if ! command -v ffmpeg >/dev/null 2>&1; then
	echo "エラー: ffmpeg が見つかりません。brew install ffmpeg などでインストールしてください。" >&2
	exit 1
fi

if [[ ! -f "$IN" ]]; then
	echo "エラー: ${IN} がありません。" >&2
	exit 1
fi

ffmpeg -y -i "$IN" \
	-an \
	-c:v libx264 \
	-crf 28 \
	-preset medium \
	-pix_fmt yuv420p \
	-movflags +faststart \
	"$OUT"

echo "完了: ${OUT}"
