#!/bin/zsh
# 「公開用」のPHPから、ダブルクリックで確認できるHTMLを「プレビュー用」に書き出す
cd "${0:A:h}" || exit 1
mkdir -p プレビュー用
cp -R 公開用/assets プレビュー用/
for f in index solution ec contact; do
  php "公開用/$f.php" | sed -E -e 's/action="contact\.php"/action="#" onsubmit="alert(`プレビューでは送信できません`);return false"/' -e 's/href="(index|solution|ec|contact)\.php/href="\1.html/g' > "プレビュー用/$f.html"
done
echo "書き出し完了"
