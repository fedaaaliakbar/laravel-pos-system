<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>فاتورة رقم #{{ $invoice->id }}</title>
    <style>
        body {
            font-family: system-ui, -apple-system, sans-serif;
            background-color: #f1f5f9;
            display: flex;
            justify-content: center;
            padding: 40px 20px;
            margin: 0;
        }
        .receipt-box {
            background: white;
            width: 350px;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            border: 1px solid #e2e8f0;
        }
        .header { text-align: center; border-bottom: 2px dashed #cbd5e1; padding-bottom: 15px; margin-bottom: 15px; }
        .header h2 { margin: 0; font-size: 20px; color: #0f172a; }
        .header p { margin: 5px 0 0 0; font-size: 12px; color: #64748b; }
        .info { font-size: 13px; margin-bottom: 15px; line-height: 1.8; color: #334155; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; margin-bottom: 15px; }
        th { border-bottom: 1px solid #cbd5e1; padding: 8px 0; text-align: right; color: #475569; }
        td { padding: 8px 0; border-bottom: 1px dashed #e2e8f0; }
        .total {
            border-top: 2px dashed #cbd5e1;
            padding-top: 12px;
            display: flex;
            justify-content: space-between;
            font-size: 16px;
            font-weight: bold;
            color: #0f172a;
        }
        .actions { margin-top: 25px; display: flex; gap: 10px; }
        .btn {
            flex: 1; padding: 10px; border: none; border-radius: 6px; font-weight: bold;
            cursor: pointer; text-align: center; text-decoration: none; font-size: 14px;
        }
        .btn-print { background-color: #2563eb; color: white; }
        .btn-back { background-color: #e2e8f0; color: #334155; }

        /* إخفاء الأزرار عند الطباعة الفعلية */
        @media print {
            body { background: white; padding: 0; }
            .receipt-box { box-shadow: none; border: none; width: 100%; }
            .actions { display: none; }
        }
    </style>
</head>
<body>

    <div class="receipt-box">
        <div class="header">
            <h2>🧾 إيصال مبيعات</h2>
            <p>نظام نقاط البيع والمخزون الذكي</p>
        </div>

        <div class="info">
            <div><strong>رقم الفاتورة:</strong> #{{ $invoice->id }}</div>
            <div><strong>اسم العميل:</strong> {{ $invoice->customer_name }}</div>
            <div><strong>التاريخ:</strong> {{ $invoice->created_at->format('Y-m-d - h:i A') }}</div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>المنتج</th>
                    <th>الكمية</th>
                    <th>السعر</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->items as $item)
                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->unit_price * $item->quantity, 2) }} د.ب</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total">
            <span>الإجمالي الكلي:</span>
            <span>{{ number_format($invoice->total_amount, 2) }} د.ب</span>
        </div>

        <div class="actions">
            <button onclick="window.print()" class="btn btn-print">🖨️ طباعة / PDF</button>
            <a href="{{ route('pos.index') }}" class="btn btn-back">عودة</a>
        </div>
    </div>

</body>
</html>
