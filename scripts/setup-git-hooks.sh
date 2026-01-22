#!/bin/bash

# Gitフックのセットアップスクリプト

HOOKS_DIR=".git/hooks"
GITHOOKS_DIR="githooks"

# .gitディレクトリが存在するか確認
if [ ! -d ".git" ]; then
    echo "❌ .gitディレクトリが見つかりません。Gitリポジトリではないようです。"
    exit 1
fi

# githooksディレクトリが存在するか確認
if [ ! -d "$GITHOOKS_DIR" ]; then
    echo "❌ $GITHOOKS_DIRディレクトリが見つかりません。"
    exit 1
fi

# hooksディレクトリが存在しない場合は作成
if [ ! -d "$HOOKS_DIR" ]; then
    mkdir -p "$HOOKS_DIR"
fi

# pre-commitフックをコピー
if [ -f "$GITHOOKS_DIR/pre-commit" ]; then
    cp "$GITHOOKS_DIR/pre-commit" "$HOOKS_DIR/pre-commit"
    chmod +x "$HOOKS_DIR/pre-commit"
    echo "✅ pre-commitフックを設定しました。"
else
    echo "❌ $GITHOOKS_DIR/pre-commitが見つかりません。"
    exit 1
fi

echo "🎉 Gitフックのセットアップが完了しました！"
