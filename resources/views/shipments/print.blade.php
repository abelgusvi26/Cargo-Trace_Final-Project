<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $shipment->isAir() ? __('app.waybill_title_air') : __('app.waybill_title_sea') }} - {{ $shipment->shipment_number }}</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900|jetbrains-mono:500,700&display=swap" rel="stylesheet" />

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: #0f172a;
            background-color: #f1f5f9;
            font-size: 11px;
            line-height: 1.45;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .mono {
            font-family: 'JetBrains Mono', monospace;
        }

        /* Top Action Bar (Screen Only) */
        .no-print {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.15s ease;
            border: 1px solid transparent;
        }
        .btn-primary {
            background-color: #0284c7;
            color: #ffffff;
        }
        .btn-primary:hover {
            background-color: #0369a1;
        }
        .btn-secondary {
            background-color: #ffffff;
            color: #334155;
            border-color: #cbd5e1;
        }
        .btn-secondary:hover {
            background-color: #f8fafc;
        }

        /* Printable Document Sheet */
        .sheet {
            max-width: 860px;
            margin: 24px auto 40px auto;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            padding: 36px 40px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -2px rgba(0,0,0,0.05);
            border-radius: 8px;
        }

        /* Document Header */
        .doc-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 16px;
            margin-bottom: 18px;
        }
        .brand-logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .brand-badge {
            width: 36px;
            height: 36px;
            background: #0284c7;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-weight: 900;
            font-size: 18px;
        }
        .brand-title {
            font-size: 18px;
            font-weight: 900;
            letter-spacing: -0.5px;
            color: #0f172a;
        }
        .brand-sub {
            font-size: 9px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }

        .doc-type {
            text-align: right;
        }
        .doc-type h1 {
            font-size: 15px;
            font-weight: 900;
            color: #0f172a;
            letter-spacing: -0.3px;
        }
        .doc-type .tag {
            display: inline-block;
            margin-top: 3px;
            padding: 2px 8px;
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 700;
            color: #0284c7;
            text-transform: uppercase;
        }

        /* Waybill Meta Bar & Barcode */
        .meta-bar {
            display: grid;
            grid-template-columns: 1fr 1fr 180px;
            gap: 16px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 12px 14px;
            margin-bottom: 18px;
        }
        .meta-item .meta-label {
            font-size: 9px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 2px;
        }
        .meta-item .meta-val {
            font-size: 13px;
            font-weight: 800;
            color: #0f172a;
        }
        .barcode-box {
            text-align: right;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            justify-content: center;
        }
        .fake-barcode {
            display: flex;
            height: 28px;
            gap: 1.5px;
            align-items: stretch;
            background: #fff;
            padding: 2px 4px;
            border: 1px solid #cbd5e1;
        }
        .barcode-bar {
            background-color: #0f172a;
        }

        /* 2-Column Info Grid */
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 18px;
        }
        .card-box {
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            overflow: hidden;
        }
        .card-header {
            background: #f1f5f9;
            padding: 6px 12px;
            font-size: 9px;
            font-weight: 800;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #e2e8f0;
        }
        .card-body {
            padding: 10px 12px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px;
        }
        .info-row:last-child {
            margin-bottom: 0;
        }
        .info-label {
            color: #64748b;
            font-size: 10px;
        }
        .info-value {
            font-weight: 700;
            color: #0f172a;
            font-size: 10px;
            text-align: right;
        }

        /* Manifest Table */
        .section-heading {
            font-size: 11px;
            font-weight: 800;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .manifest-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
            margin-bottom: 18px;
            border: 1px solid #e2e8f0;
        }
        .manifest-table th {
            background: #f8fafc;
            color: #475569;
            font-weight: 800;
            text-transform: uppercase;
            padding: 6px 10px;
            border: 1px solid #e2e8f0;
            font-size: 9px;
            text-align: left;
        }
        .manifest-table td {
            padding: 7px 10px;
            border: 1px solid #e2e8f0;
            color: #1e293b;
        }
        .manifest-table tr:nth-child(even) td {
            background: #fafafa;
        }

        /* Financials & Status Stamp */
        .bottom-summary {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 16px;
            margin-bottom: 24px;
        }
        .stamp-box {
            border: 2px dashed {{ $shipment->isPaid() ? '#10b981' : '#f59e0b' }};
            background: {{ $shipment->isPaid() ? 'rgba(16, 185, 129, 0.04)' : 'rgba(245, 158, 11, 0.04)' }};
            border-radius: 8px;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .stamp-text-title {
            font-size: 15px;
            font-weight: 900;
            color: {{ $shipment->isPaid() ? '#047857' : '#b45309' }};
            letter-spacing: 0.5px;
        }
        .stamp-text-sub {
            font-size: 9px;
            color: #64748b;
            margin-top: 2px;
        }

        .billing-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }
        .billing-table td {
            padding: 4px 0;
        }
        .billing-table tr.total-row td {
            border-top: 1px solid #0f172a;
            padding-top: 6px;
            font-size: 13px;
            font-weight: 900;
            color: #0f172a;
        }

        /* Signatures */
        .signature-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 16px;
            margin-top: 20px;
            padding-top: 14px;
            border-top: 1px solid #e2e8f0;
        }
        .sign-col {
            text-align: center;
        }
        .sign-title {
            font-size: 9px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 48px;
        }
        .sign-line {
            border-bottom: 1px solid #334155;
            width: 80%;
            margin: 0 auto 4px auto;
        }
        .sign-name {
            font-size: 10px;
            font-weight: 700;
            color: #0f172a;
        }

        /* Document Footer Legal */
        .doc-footer {
            margin-top: 24px;
            padding-top: 12px;
            border-top: 1px solid #e2e8f0;
            font-size: 8px;
            color: #94a3b8;
            text-align: center;
            line-height: 1.4;
        }

        /* Print Media Styles */
        @media print {
            body {
                background: #ffffff;
                color: #000000;
            }
            .no-print {
                display: none !important;
            }
            .sheet {
                border: none;
                margin: 0;
                padding: 0;
                box-shadow: none;
                max-width: 100%;
            }
            @page {
                size: A4 portrait;
                margin: 1.2cm;
            }
        }
    </style>
</head>
<body>

    <!-- On-screen Navigation & Print Toolbar -->
    <div class="no-print">
        <div style="display: flex; align-items: center; gap: 12px;">
            <a href="{{ route('shipments.show', $shipment->id) }}" class="btn btn-secondary">
                &larr; {{ __('app.back_to_details') }}
            </a>
            <span style="font-size: 12px; color: #64748b; font-weight: 500;">
                {{ __('app.print_tip_pdf') }}
            </span>
        </div>
        <div style="display: flex; align-items: center; gap: 8px;">
            <button type="button" onclick="window.playNotificationChime && window.playNotificationChime('success'); window.print();" class="btn btn-primary">
                🖨️ {{ __('app.print_document_btn') }}
            </button>
        </div>
    </div>

    <!-- Official Printable Sheet -->
    <div class="sheet">
        <!-- Document Header -->
        <div class="doc-header">
            <div class="brand-logo">
                <div class="brand-badge">TLC</div>
                <div>
                    <div class="brand-title">Talamau Logistic Cargo</div>
                    <div class="brand-sub">{{ __('app.waybill_official_tag') }}</div>
                </div>
            </div>

            <div class="doc-type">
                <h1>{{ $shipment->isAir() ? __('app.waybill_title_air') : __('app.waybill_title_sea') }}</h1>
                <span class="tag">
                    {{ $shipment->isAir() ? '✈️ ' . __('app.transport_mode_air') : '🚢 ' . __('app.transport_mode_sea') }}
                </span>
            </div>
        </div>

        <!-- Meta Bar with Barcode Simulation -->
        <div class="meta-bar">
            <div class="meta-item">
                <div class="meta-label">{{ __('app.col_shipment_no') }}</div>
                <div class="meta-val mono" style="color: #0284c7;">{{ $shipment->shipment_number }}</div>
            </div>
            <div class="meta-item">
                <div class="meta-label">{{ __('app.col_timestamp') }} / {{ __('app.payment_time') }}</div>
                <div class="meta-val mono">{{ $shipment->created_at->format('d M Y, H:i') }} WIB</div>
            </div>
            <div class="barcode-box">
                <!-- Visual Code 128 SVG Barcode Generator -->
                <div class="fake-barcode">
                    <span class="barcode-bar" style="width: 2px;"></span>
                    <span class="barcode-bar" style="width: 1px; margin-left: 2px;"></span>
                    <span class="barcode-bar" style="width: 3px; margin-left: 1px;"></span>
                    <span class="barcode-bar" style="width: 1px; margin-left: 2px;"></span>
                    <span class="barcode-bar" style="width: 2px; margin-left: 1px;"></span>
                    <span class="barcode-bar" style="width: 4px; margin-left: 2px;"></span>
                    <span class="barcode-bar" style="width: 1px; margin-left: 1px;"></span>
                    <span class="barcode-bar" style="width: 3px; margin-left: 2px;"></span>
                    <span class="barcode-bar" style="width: 2px; margin-left: 1px;"></span>
                    <span class="barcode-bar" style="width: 1px; margin-left: 3px;"></span>
                    <span class="barcode-bar" style="width: 3px; margin-left: 1px;"></span>
                    <span class="barcode-bar" style="width: 2px; margin-left: 2px;"></span>
                    <span class="barcode-bar" style="width: 4px; margin-left: 1px;"></span>
                    <span class="barcode-bar" style="width: 1px; margin-left: 2px;"></span>
                    <span class="barcode-bar" style="width: 2px; margin-left: 1px;"></span>
                    <span class="barcode-bar" style="width: 3px; margin-left: 2px;"></span>
                    <span class="barcode-bar" style="width: 1px; margin-left: 1px;"></span>
                    <span class="barcode-bar" style="width: 2px; margin-left: 2px;"></span>
                    <span class="barcode-bar" style="width: 3px; margin-left: 1px;"></span>
                    <span class="barcode-bar" style="width: 1px; margin-left: 2px;"></span>
                    <span class="barcode-bar" style="width: 4px; margin-left: 1px;"></span>
                    <span class="barcode-bar" style="width: 2px; margin-left: 1px;"></span>
                </div>
                <span class="mono" style="font-size: 8px; color: #64748b; margin-top: 2px;">*{{ $shipment->shipment_number }}*</span>
            </div>
        </div>

        <!-- 2-Column: Consignor & Consignee -->
        <div class="grid-2">
            <div class="card-box">
                <div class="card-header">{{ __('app.consignor_details') }}</div>
                <div class="card-body">
                    <div style="font-weight: 800; font-size: 11px; color: #0f172a; margin-bottom: 2px;">
                        Talamau Logistic Cargo Hub
                    </div>
                    <div style="color: #475569; font-size: 10px; margin-bottom: 6px;">
                        Terminal {{ $shipment->origin->name ?? 'Primary Hub' }} • {{ $shipment->origin->city ?? 'Jakarta' }}, {{ $shipment->origin->country ?? 'ID' }}
                    </div>
                    <div class="info-row">
                        <span class="info-label">{{ __('app.col_carrier') }}:</span>
                        <span class="info-value">{{ $shipment->carrier->name ?? '-' }} ({{ $shipment->carrier->code ?? '' }})</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">{{ __('app.vessel_aircraft_ref') }}:</span>
                        <span class="info-value mono">{{ $shipment->isAir() ? 'FLIGHT CT-' . substr($shipment->shipment_number, -4) : 'VESSEL MV-' . substr($shipment->shipment_number, -4) }}</span>
                    </div>
                </div>
            </div>

            <div class="card-box">
                <div class="card-header">{{ __('app.consignee_details') }}</div>
                <div class="card-body">
                    <div style="font-weight: 800; font-size: 11px; color: #0f172a; margin-bottom: 2px;">
                        {{ $shipment->customer->name ?? 'Consignee Client' }}
                    </div>
                    <div style="color: #475569; font-size: 10px; margin-bottom: 6px;">
                        {{ $shipment->customer->company ?? 'Enterprise Cargo Client' }}
                    </div>
                    <div class="info-row">
                        <span class="info-label">{{ __('app.lbl_email') }}:</span>
                        <span class="info-value mono">{{ $shipment->customer->email ?? '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">{{ __('app.lbl_phone') }}:</span>
                        <span class="info-value mono">{{ $shipment->customer->phone ?? '+62 812-xxxx-xxxx' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2-Column: Routing Details -->
        <div class="card-box" style="margin-bottom: 18px;">
            <div class="card-header">{{ __('app.routing_details') }}</div>
            <div class="card-body">
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 12px;">
                    <div>
                        <div class="info-label">{{ __('app.origin_hub') }}</div>
                        <div style="font-weight: 800; font-size: 11px; color: #0f172a; margin-top: 1px;">
                            {{ $shipment->origin->name ?? '-' }}
                        </div>
                        <div style="font-size: 9px; color: #64748b;">{{ $shipment->origin->city }}, {{ $shipment->origin->country }}</div>
                    </div>
                    <div>
                        <div class="info-label">{{ __('app.destination_hub') }}</div>
                        <div style="font-weight: 800; font-size: 11px; color: #0f172a; margin-top: 1px;">
                            {{ $shipment->destination->name ?? '-' }}
                        </div>
                        <div style="font-size: 9px; color: #64748b;">{{ $shipment->destination->city }}, {{ $shipment->destination->country }}</div>
                    </div>
                    <div>
                        <div class="info-label">{{ __('app.expected_departure') }}</div>
                        <div class="mono" style="font-weight: 700; font-size: 10px; color: #0f172a; margin-top: 1px;">
                            {{ $shipment->expected_departure->format('d M Y H:i') }}
                        </div>
                        <div style="font-size: 9px; color: #64748b;">ETD Schedule</div>
                    </div>
                    <div>
                        <div class="info-label">{{ __('app.estimated_arrival') }}</div>
                        <div class="mono" style="font-weight: 700; font-size: 10px; color: #0f172a; margin-top: 1px;">
                            {{ $shipment->estimated_arrival ? $shipment->estimated_arrival->format('d M Y H:i') : $shipment->expected_arrival->format('d M Y H:i') }}
                        </div>
                        <div style="font-size: 9px; color: #64748b;">ETA Variance</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Manifest Items Table -->
        <div class="section-heading">
            <span>{{ __('app.items_manifest') }}</span>
            <span style="font-size: 9px; color: #64748b; font-weight: 600;">
                {{ __('app.cargo_type') }}: <strong>{{ $shipment->cargo_type }}</strong>
            </span>
        </div>

        <table class="manifest-table">
            <thead>
                <tr>
                    <th style="width: 35px; text-align: center;">No</th>
                    <th>{{ __('app.lbl_item_name') }}</th>
                    <th style="width: 90px;">{{ __('app.lbl_hs_code') }}</th>
                    <th style="width: 65px; text-align: center;">{{ __('app.lbl_quantity') }}</th>
                    <th style="width: 85px; text-align: right;">{{ __('app.weight_col') }}</th>
                    <th style="width: 85px; text-align: right;">{{ __('app.volume_col') }}</th>
                    <th style="width: 95px;">{{ __('app.dimensions_col') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($shipment->items as $idx => $item)
                <tr>
                    <td style="text-align: center;" class="mono">{{ $idx + 1 }}</td>
                    <td style="font-weight: 700;">{{ $item->item_name }}</td>
                    <td class="mono" style="color: #0284c7;">{{ $item->hs_code ?? '8471.30.00' }}</td>
                    <td style="text-align: center;" class="mono">{{ $item->quantity }} pcs</td>
                    <td style="text-align: right;" class="mono">{{ number_format($item->weight, 2) }}</td>
                    <td style="text-align: right;" class="mono">{{ number_format($item->volume, 3) }}</td>
                    <td style="font-size: 9px; color: #64748b;">{{ $item->dimensions ?? 'Standard Box' }}</td>
                </tr>
                @empty
                <tr>
                    <td style="text-align: center;" class="mono">1</td>
                    <td style="font-weight: 700;">{{ $shipment->cargo_type }}</td>
                    <td class="mono" style="color: #0284c7;">8471.30.00</td>
                    <td style="text-align: center;" class="mono">1 Lot</td>
                    <td style="text-align: right;" class="mono">{{ number_format($shipment->weight, 2) }}</td>
                    <td style="text-align: right;" class="mono">{{ number_format($shipment->volume ?? 0.85, 3) }}</td>
                    <td style="font-size: 9px; color: #64748b;">Consolidated Pallet</td>
                </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr style="background: #f8fafc; font-weight: 800;">
                    <td colspan="4" style="text-align: right; text-transform: uppercase;">{{ __('app.declared_weight') }}:</td>
                    <td style="text-align: right;" class="mono">{{ number_format($shipment->weight, 2) }} kg</td>
                    <td style="text-align: right;" class="mono">{{ number_format($shipment->volume ?? 0.85, 3) }} m³</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>

        <!-- Financial Summary & Official Payment Stamp -->
        <div class="bottom-summary">
            <!-- Stamp Box -->
            <div class="stamp-box">
                <div>
                    <div class="stamp-text-title">
                        {{ $shipment->isPaid() ? '✓ ' . __('app.payment_settled_stamp') : '⏳ ' . __('app.payment_unpaid_stamp') }}
                    </div>
                    <div class="stamp-text-sub">
                        @if($shipment->isPaid())
                            {{ __('app.payment_ref_id') }}: <span class="mono" style="font-weight: 700;">{{ $shipment->payment_reference ?? 'QRIS-' . substr($shipment->shipment_number, -6) }}</span><br/>
                            {{ __('app.payment_method') }}: <strong>{{ $shipment->payment_method ?? 'QRIS BCA' }}</strong>
                        @else
                            {{ __('app.awaiting_payment_desc') }}
                        @endif
                    </div>
                </div>
                <div style="text-align: right;">
                    <div style="width: 50px; height: 50px; border: 2px solid {{ $shipment->isPaid() ? '#10b981' : '#f59e0b' }}; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 8px; font-weight: 900; color: {{ $shipment->isPaid() ? '#047857' : '#b45309' }}; text-transform: uppercase; transform: rotate(-12deg);">
                        {{ $shipment->isPaid() ? 'VERIFIED' : 'PENDING' }}
                    </div>
                </div>
            </div>

            <!-- Billing Breakdown -->
            <div>
                <table class="billing-table">
                    <tr>
                        <td class="info-label">{{ __('app.cargo_weight_rate') }}:</td>
                        <td class="info-value mono">{{ number_format($shipment->weight, 1) }} kg &times; {{ $shipment->isAir() ? 'Rp 85.000' : 'Rp 25.000' }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">{{ __('app.col_status') }}:</td>
                        <td class="info-value">
                            <span style="color: #0284c7; font-weight: 800;">{{ __('app.status_' . strtolower($shipment->current_status)) ?? $shipment->current_status }}</span>
                        </td>
                    </tr>
                    <tr class="total-row">
                        <td>{{ __('app.total_shipping_cost') }}:</td>
                        <td style="text-align: right; color: #0284c7;" class="mono">{{ $shipment->formatted_total_cost }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Official Signatures -->
        <div class="signature-grid">
            <div class="sign-col">
                <div class="sign-title">{{ __('app.officer_signature') }}</div>
                <div class="sign-line"></div>
                <div class="sign-name">Dispatcher Talamau Logistic Cargo</div>
            </div>
            <div class="sign-col">
                <div class="sign-title">{{ __('app.carrier_signature') }}</div>
                <div class="sign-line"></div>
                <div class="sign-name">{{ $shipment->carrier->name ?? 'Carrier Master' }}</div>
            </div>
            <div class="sign-col">
                <div class="sign-title">{{ __('app.receiver_signature') }}</div>
                <div class="sign-line"></div>
                <div class="sign-name">{{ $shipment->customer->name ?? 'Consignee' }}</div>
            </div>
        </div>

        <!-- Document Footer -->
        <div class="doc-footer">
            Surat Jalan &amp; Resi Resmi Talamau Logistic Cargo • Dokumen sah pengangkutan multi-modal kargo internasional sesuai standar IATA &amp; IMO.<br/>
            Untuk verifikasi keaslian manifes, kunjungi <span class="mono">{{ url('/track?number=' . $shipment->shipment_number) }}</span>.
        </div>
    </div>

</body>
</html>