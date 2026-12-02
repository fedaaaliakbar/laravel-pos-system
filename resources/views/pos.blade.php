<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>نظام الكاشير والمخزون</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f1f5f9; margin: 0; color: #1e293b; }
        .header { background: #0f172a; color: white; padding: 20px 40px; }
        .container { max-width: 1200px; margin: 20px auto; padding: 0 20px; }
        .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 20px; }
        .stat-box { background: white; padding: 15px; border-radius: 10px; border: 1px solid #cbd5e1; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        .card { background: white; padding: 20px; border-radius: 10px; border: 1px solid #cbd5e1; }
        input, select { width: 100%; padding: 8px; margin: 5px 0 12px 0; border: 1px solid #94a3b8; border-radius: 6px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #2563eb; color: white; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; text-align: right; }
        th, td { padding: 10px; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
        .alert { padding: 12px; background: #fee2e2; color: #991b1b; border-radius: 8px; margin-bottom: 15px; font-weight: bold; }
        .success { padding: 12px; background: #dcfce7; color: #166534; border-radius: 8px; margin-bottom: 15px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header"><h2>🛒 نظام نقاط البيع والمخزون (POS)</h2></div>
    <div class="container">
        <div class="stats">
            <div class="stat-box"><strong>مبيعات اليوم:</strong> {{ number_format($todaySales, 2) }} د.ب</div>
            <div class="stat-box"><strong>فواتير اليوم:</strong> {{ $todayInvoicesCount }}</div>
            <div class="stat-box"><strong>نواقص المخزون:</strong> {{ $lowStockProducts->count() }}</div>
        </div>

        @if(session('success')) <div class="success">{{ session('success') }}</div> @endif
        @if(session('error')) <div class="alert">{{ session('error') }}</div> @endif

        <div class="grid">
            <div class="card">
                <h3>🧾 إصدار فاتورة</h3>
                <label>بحث بالباركود:</label>
                <input type="text" id="barcodeInput" placeholder="اكتب 1001 أو 1002...">
                <form action="{{ route('invoices.store') }}" method="POST">
                    @csrf
                    <label>المنتج:</label>
                    <select name="product_id" id="productSelect" required>
                        <option value="">-- اختر المنتج --</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}" data-barcode="{{ $p->barcode }}">{{ $p->name }} ({{ $p->price }} د.ب) - متوفر: {{ $p->stock }}</option>
                        @endforeach
                    </select>
                    <label>الكمية:</label>
                    <input type="number" name="quantity" value="1" min="1" required>
                    <label>اسم العميل:</label>
                    <input type="text" name="customer_name" placeholder="عميل نقدي">
                    <button type="submit">إتمام البيع</button>
                </form>
            </div>

            <div class="card">
                <h3>📦 إضافة منتج جديد</h3>
                <form action="{{ route('products.store') }}" method="POST">
                    @csrf
                    <label>اسم المنتج:</label>
                    <input type="text" name="name" required>
                    <label>الباركود:</label>
                    <input type="text" name="barcode" required>
                    <label>السعر:</label>
                    <input type="number" step="0.01" name="price" required>
                    <label>الكمية:</label>
                    <input type="number" name="stock" required>
                    <button type="submit" style="background: #10b981;">حفظ المنتج</button>
                </form>
            </div>
        </div>

        <div class="grid">
            <div class="card">
                <h3>📊 جرد المخزون</h3>
                <table>
                    <tr><th>الباركود</th><th>الاسم</th><th>السعر</th><th>المخزون</th></tr>
                    @foreach($products as $p)
                        <tr><td>{{ $p->barcode }}</td><td>{{ $p->name }}</td><td>{{ $p->price }}</td><td>{{ $p->stock }}</td></tr>
                    @endforeach
                </table>
            </div>

            <div class="card">
                <h3>📑 آخر الفواتير</h3>
                <table>
                    <tr><th>رقم</th><th>العميل</th><th>الإجمالي</th><th>طباعة</th></tr>
                    @foreach($invoices as $inv)
                        <tr>
                            <td>#{{ $inv->id }}</td>
                            <td>{{ $inv->customer_name }}</td>
                            <td>{{ $inv->total_amount }} د.ب</td>
                            <td><a href="{{ route('invoices.print', $inv->id) }}">🖨️ إيصال</a></td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('barcodeInput').addEventListener('input', function() {
            let val = this.value.trim();
            let sel = document.getElementById('productSelect');
            for (let opt of sel.options) {
                if (opt.dataset.barcode === val) { sel.value = opt.value; break; }
            }
        });
    </script>
</body>
</html>
