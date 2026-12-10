#!/usr/bin/env bash
# Usage: tests/lighthouse.sh <label> [base_url]   e.g. tests/lighthouse.sh before
# Logs in as demo@example.com, audits /login and the dashboard (mobile preset) and writes docs/lighthouse/<label>-*.json
set -e
LABEL=${1:-run}; BASE=${2:-http://127.0.0.1:8080}
OUT="$(dirname "$0")/../docs/lighthouse"; mkdir -p "$OUT"
JAR=$(mktemp)
TOKEN=$(curl -s -c "$JAR" "$BASE/login" | grep -o 'name="csrf" value="[a-f0-9]*"' | sed 's/.*value="//;s/"//')
curl -s -o /dev/null -c "$JAR" -b "$JAR" -d "csrf=$TOKEN&email=demo@example.com&password=Demo1234" "$BASE/login"
SID=$(grep PHPSESSID "$JAR" | awk '{print $7}')
FLAGS="--headless=new --no-sandbox --disable-gpu"
CATS="performance,accessibility,best-practices,seo"
npx --yes lighthouse "$BASE/login" --chrome-flags="$FLAGS" --only-categories=$CATS --output=json --output-path="$OUT/$LABEL-login.json" --quiet
npx --yes lighthouse "$BASE/" --chrome-flags="$FLAGS" --only-categories=$CATS --extra-headers="{\"Cookie\":\"PHPSESSID=$SID\"}" --output=json --output-path="$OUT/$LABEL-dashboard.json" --quiet
python3 - "$OUT" "$LABEL" <<'PY'
import json,sys
out,label=sys.argv[1:3]
for page in ("login","dashboard"):
    d=json.load(open(f"{out}/{label}-{page}.json"))
    s={k:round(v["score"]*100) for k,v in d["categories"].items()}
    print(label,page,s)
PY
