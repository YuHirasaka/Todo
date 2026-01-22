# Gitフックの設定

このプロジェクトでは、コミット前に自動でPHPUnitテストを実行するpre-commitフックが設定できます。

## セットアップ方法

### 方法1: セットアップスクリプトを実行

```bash
bash scripts/setup-git-hooks.sh
```

### 方法2: Composerスクリプトを使用

```bash
cd src
composer run-script setup-git-hooks
```

## 動作

- `git commit`を実行すると、自動的にPHPUnitテストが実行されます
- テストが失敗した場合、コミットは中止されます
- テストが成功した場合のみ、コミットが完了します

## 手動でスキップする場合

テストをスキップしてコミットする場合は、`--no-verify`オプションを使用してください：

```bash
git commit --no-verify -m "コミットメッセージ"
```

ただし、通常はこのオプションは使用しないことを推奨します。

## トラブルシューティング

### vendorディレクトリが見つからない

```bash
cd src
composer install
```

### .envファイルが見つからない

```bash
cd src
cp .env.example .env
php artisan key:generate
```
