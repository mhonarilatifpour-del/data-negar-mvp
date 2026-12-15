import csv
from collections import Counter, defaultdict
from pathlib import Path

root = Path(__file__).resolve().parents[1] / "products" / "file-quality-pro"

def load(name):
    with (root / name).open(newline="", encoding="utf-8") as f:
        return list(csv.DictReader(f))

lines = load("05-exercise-sales-lines.csv")
payments = load("06-exercise-payments.csv")
assert len(lines) == 6, f"Expected 6 sales lines, got {len(lines)}"
assert len(payments) == 6, f"Expected 6 payment rows, got {len(payments)}"

sales_by_invoice = defaultdict(list)
payments_by_invoice = defaultdict(list)
for row in lines:
    sales_by_invoice[row["invoice_id"]].append(int(row["quantity"]) * int(row["unit_price"]))
for row in payments:
    payments_by_invoice[row["invoice_id"]].append(int(row["payment_amount"]))

sales_total = sum(sum(v) for v in sales_by_invoice.values())
payment_total = sum(sum(v) for v in payments_by_invoice.values())
joined_rows = 0
joined_sales_total = 0
for invoice_id in sales_by_invoice.keys() & payments_by_invoice.keys():
    joined_rows += len(sales_by_invoice[invoice_id]) * len(payments_by_invoice[invoice_id])
    joined_sales_total += sum(sales_by_invoice[invoice_id]) * len(payments_by_invoice[invoice_id])

assert len(sales_by_invoice) == 4
assert len(payments_by_invoice) == 4
assert sales_total == 995000, sales_total
assert payment_total == 995000, payment_total
assert joined_rows == 10, joined_rows
assert joined_sales_total == 1760000, joined_sales_total
print("Product data validation passed: 6 lines, 6 payments, 4 invoices, sales=995000, payments=995000, joined rows=10, duplicated sales sum=1760000.")
