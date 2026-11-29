#!/usr/bin/env bash
# check.sh: the translations repository's pull-request check.
#
# Written by the panel's tools/i18n/export.sh (source: tools/i18n/check-packs.sh
# in the panel repository); never edit it in the translations repository.
#
# Run it from the repository's top folder, which holds en.json (the panel's
# catalogue), validate.php (the panel's pack validator) and locales/. Needs
# only bash and php. Every finding is an error: one line per finding,
# "<file>: <key>: <reason>"; with GITHUB_ACTIONS=true each is also printed as
# a GitHub "::error" annotation.
#
# Exit 0: no findings (also with no packs; locales/ itself must exist, and
# may hold only .gitkeep). Exit 1: any finding. Exit 2: php,
# en.json or validate.php is missing.
#
# File names follow the panel's pack build (tools/i18n/lib-lang.sh): only
# regular files locales/<code>.json, <code> a locale code, not exactly en,
# not a right-to-left language. Anything else under locales/ (other than
# locales/.gitkeep) is a finding, and only good names reach the validator.
set -uo pipefail

# Copied from tools/i18n/lib-lang.sh (a panel test keeps them equal).
LANG_CODE_RE='^[a-z]{2,3}(_[A-Z][a-z]{3})?(_[A-Z]{2})?$'
LANG_RTL="ar he fa ur ps sd ug yi dv ckb"

UNKNOWN_HINT="(not in en.json: the English changed or en.json is older than your pack; remove the entry or wait for the next en.json)"

usage_fail() { echo "check.sh: $*" >&2; exit 2; }

command -v php >/dev/null 2>&1 || usage_fail "php is needed to validate the packs"
[ -f en.json ] || usage_fail "en.json is missing: run check.sh from the repository's top folder"
[ -f validate.php ] || usage_fail "validate.php is missing: run check.sh from the repository's top folder"

findings=0

# GitHub workflow command escaping: data (the message) and a property value.
gh_data() {
  local s=$1
  s=${s//"%"/%25}
  s=${s//$'\r'/%0D}
  s=${s//$'\n'/%0A}
  printf '%s' "$s"
}
gh_property() {
  local s
  s=$(gh_data "$1")
  s=${s//":"/%3A}
  s=${s//","/%2C}
  printf '%s' "$s"
}

# finding FILE LINE: one finding, plus its annotation on GitHub.
finding() {
  local file=$1 line=$2 text=$2
  findings=1
  printf '%s\n' "$line"
  if [ "${GITHUB_ACTIONS:-}" = true ]; then
    case $line in *": unknown") text="$line $UNKNOWN_HINT" ;; esac
    printf '::error file=%s::%s\n' "$(gh_property "$file")" "$(gh_data "$text")"
  fi
}

# A file name as printed: shell-quoted when it holds anything unusual, so a
# name can never break a line or start one of its own.
shown() {
  if [[ "$1" =~ ^[A-Za-z0-9._/%:@+=-]+$ ]]; then
    printf '%s' "$1"
  else
    printf '%q' "$1"
  fi
}

code_rtl() {
  local base=${1%%_*} rtl
  for rtl in $LANG_RTL; do
    [ "$base" != "$rtl" ] || return 0
  done
  return 1
}

# name_reason PATH: empty for a pack the validator should read, else the reason.
name_reason() {
  local path=$1 name code
  name=${path#locales/}
  case $name in */*) echo "bad file name"; return ;; esac
  if [ -L "$path" ] || [ ! -f "$path" ]; then echo "bad file name"; return; fi
  case $name in *.json) ;; *) echo "bad file name"; return ;; esac
  code=${name%.json}
  if ! [[ "$code" =~ $LANG_CODE_RE ]]; then echo "bad file name"; return; fi
  if [ "$code" = en ]; then echo "en is the source language"; return; fi
  if code_rtl "$code"; then echo "right-to-left languages are not supported yet"; return; fi
}

good=()
if [ -L locales ] || { [ -e locales ] && [ ! -d locales ]; }; then
  finding locales "locales: -: bad file name"
elif [ ! -e locales ]; then
  finding locales "locales: -: no locales folder"
else
  entries=$(mktemp "${TMPDIR:-/tmp}/check-packs.XXXXXX") || usage_fail "cannot create a temporary file"
  trap 'rm -f "$entries"' EXIT
  find locales -mindepth 1 -print0 | LC_ALL=C sort -z > "$entries"
  while IFS= read -r -d '' path; do
    if [ "$path" = locales/.gitkeep ] && [ -f "$path" ] && [ ! -L "$path" ]; then
      continue
    fi
    reason=$(name_reason "$path")
    if [ -n "$reason" ]; then
      shown_path=$(shown "$path")
      finding "$shown_path" "$shown_path: -: $reason"
    else
      good+=("$path")
    fi
  done < "$entries"
fi

if [ "${#good[@]}" -gt 0 ]; then
  rc=0
  out=$(php validate.php en.json "${good[@]}") || rc=$?
  lines=0
  while IFS= read -r line; do
    [ -n "$line" ] || continue
    lines=1
    finding "${line%%: *}" "$line"
  done <<EOF
$out
EOF
  if [ "$rc" -gt 1 ] || { [ "$rc" -eq 1 ] && [ "$lines" -eq 0 ]; }; then
    finding - "-: -: the validator failed (exit $rc)"
  fi
fi

exit "$findings"
