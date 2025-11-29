<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <title>Hasil Diagnostik — ITS Pecahan</title>

    <style>
        :root{
            --bg:#f5f7fb;
            --card:#ffffff;
            --muted:#6b7280;
            --accent:#2463e8;
            --success:#10b981;
            --danger:#ef4444;
            --glass: rgba(255,255,255,0.9);
        }
        *{box-sizing:border-box}
        body{
            margin:0;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
            background:var(--bg);
            color:#0f172a;
            -webkit-font-smoothing:antialiased;
            -moz-osx-font-smoothing:grayscale;
        }

        .wrap{
            max-width:1100px;
            margin:28px auto;
            padding:24px;
        }

        .header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:12px;
            margin-bottom:18px;
        }

        .title{
            font-size:26px;
            font-weight:700;
        }
        .subtitle{
            color:var(--muted);
            font-size:14px;
        }

        .grid{
            display:grid;
            grid-template-columns: 1fr 420px;
            gap:20px;
        }

        .card{
            background:var(--card);
            border-radius:12px;
            padding:18px;
            box-shadow: 0 8px 30px rgba(15,23,42,0.06);
        }

        /* left column */
        .chart-area{
            padding:8px 6px 6px 6px;
        }

        #barCanvas{
            width:100%;
            height:320px;
            display:block;
            background: linear-gradient(180deg, rgba(36,99,232,0.03), rgba(36,99,232,0.01));
            border-radius:8px;
            padding:8px;
        }

        .legend{
            display:flex;
            gap:12px;
            margin-top:12px;
            align-items:center;
            flex-wrap:wrap;
        }
        .legend .item{display:flex;gap:8px;align-items:center;font-size:13px;color:var(--muted)}
        .dot{width:12px;height:12px;border-radius:3px}

        /* right column */
        .side {
            display:flex;
            flex-direction:column;
            gap:12px;
        }

        .score-box{
            display:flex;
            align-items:center;
            gap:16px;
            justify-content:space-between;
        }

        .big-score{
            font-size:40px;
            font-weight:800;
            color:#111827;
        }
        .score-meta{color:var(--muted);font-size:14px}

        .kc-list{margin-top:8px}
        .kc-item{
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:10px 12px;
            border-radius:8px;
            background: linear-gradient(180deg, rgba(0,0,0,0.01), rgba(0,0,0,0.01));
            margin-bottom:8px;
            gap:12px;
        }
        .kc-name{font-weight:600}
        .kc-count{font-weight:700;color:#111827}

        .recommend{
            margin-top:8px;
            padding:14px;
            border-radius:10px;
            background: linear-gradient(90deg, rgba(16,185,129,0.08), rgba(16,185,129,0.03));
            color:#065f46;
            font-weight:700;
        }

        .actions{
            display:flex;
            gap:10px;
            margin-top:16px;
        }
        .btn{
            padding:10px 14px;
            border-radius:10px;
            background:var(--accent);
            color:white;
            font-weight:700;
            border:none;
            cursor:pointer;
        }
        .btn.secondary{
            background:#f3f4f6;
            color:#111827;
            font-weight:600;
        }

        .note{font-size:13px;color:var(--muted);margin-top:8px}

        /* responsive */
        @media (max-width:980px){
            .grid{grid-template-columns: 1fr; }
            #barCanvas{height:260px}
        }
    </style>
</head>
<body>
<div class="wrap">

    <div class="header">
        <div>
            <div class="title">Hasil Diagnostik Pretest</div>
            <div class="subtitle">Ringkasan hasil pretest & analisis KC (Knowledge Component)</div>
        </div>

        <div style="text-align:right">
            <div style="font-size:13px;color:var(--muted)">Pengguna: <strong>{{ auth()->user()->name }}</strong></div>
            <div style="margin-top:6px;color:var(--muted);font-size:13px">Tanggal: <strong>{{ \Carbon\Carbon::parse($latest->created_at)->format('d M Y H:i') }}</strong></div>
        </div>
    </div>

    <div class="grid">
        <!-- LEFT: CHART -->
        <div class="card chart-area">
            <canvas id="barCanvas"></canvas>

            <div class="legend" id="legendBox"></div>

            <div class="note">
                Warna batang menunjukkan tingkat kesalahan per KC. Semakin merah, semakin banyak kesalahan.
            </div>
        </div>

        <!-- RIGHT: DETAILS -->
        <div class="side">
            <div class="card score-box">
                <div>
                    <div style="font-size:14px;color:var(--muted)">Skor Pretest</div>
                    <div class="big-score">{{ $latest->score }}<span style="font-size:18px;color:var(--muted)"> / {{ $latest->total }}</span></div>
                </div>
                <div style="text-align:right">
                    <div class="score-meta">Total Soal: <strong>{{ $latest->total }}</strong></div>
                    <div class="score-meta">Waktu: <strong>{{ \Carbon\Carbon::parse($latest->created_at)->diffForHumans() }}</strong></div>
                </div>
            </div>

            <div class="card">
                <div style="font-weight:700;margin-bottom:8px">Analisis Kesalahan per KC</div>

                <div class="kc-list">
                    @foreach($kc_info as $kc_id => $kc_name)
                        <div class="kc-item">
                            <div class="kc-name">{{ $kc_name }}</div>
                            <div class="kc-count">{{ $kc_errors[$kc_id] ?? 0 }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card">
                <div style="font-weight:700;margin-bottom:8px">Rekomendasi Materi</div>
                <div class="recommend">
                    {{ $recommend }}
                </div>

                <div class="actions">
                    <button class="btn" id="downloadBtn">Download PNG</button>
                    <button class="btn secondary" id="backBtn">Kembali ke Dashboard</button>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- SCRIPT: draw chart & heatmap -->
<script>
    (function(){
        // data dari server
        const kcErrors = {!! json_encode($kc_errors) !!};
        const kcInfo = {!! json_encode($kc_info) !!};

        // ubah jadi arrays terurut by key
        const labels = [];
        const data = [];
        for (const k in kcInfo){
            labels.push(kcInfo[k]);
            data.push(parseInt(kcErrors[k] || 0));
        }

        // canvas setup
        const canvas = document.getElementById('barCanvas');
        const ctx = canvas.getContext('2d');

        // resize canvas sesuai container
        function resizeCanvas(){
            const rect = canvas.getBoundingClientRect();
            canvas.width = Math.floor(rect.width * devicePixelRatio);
            canvas.height = Math.floor(rect.height * devicePixelRatio);
            ctx.setTransform(devicePixelRatio,0,0,devicePixelRatio,0,0);
            draw();
        }

        // helper: map value to color from green -> yellow -> red
        function valueToHeatColor(v, maxV){
            if(maxV === 0) maxV = 1;
            const ratio = Math.max(0, Math.min(1, v / maxV));
            // interpolate green -> yellow -> red
            // green (16,185,129) to yellow (250,204,21) to red (239,68,68)
            if(ratio < 0.5){
                // green -> yellow
                const t = ratio / 0.5;
                const r = Math.round(16 + (250-16)*t);
                const g = Math.round(185 + (204-185)*t);
                const b = Math.round(129 + (21-129)*t);
                return `rgb(${r},${g},${b})`;
            } else {
                // yellow -> red
                const t = (ratio - 0.5)/0.5;
                const r = Math.round(250 + (239-250)*t);
                const g = Math.round(204 + (68-204)*t);
                const b = Math.round(21 + (68-21)*t);
                return `rgb(${r},${g},${b})`;
            }
        }

        function draw(){
            const w = canvas.width / devicePixelRatio;
            const h = canvas.height / devicePixelRatio;
            ctx.clearRect(0,0,w,h);

            // layout
            const padding = {left:60, right:20, top:20, bottom:60};
            const chartW = w - padding.left - padding.right;
            const chartH = h - padding.top - padding.bottom;
            const barCount = data.length;
            const gap = Math.max(8, Math.floor(chartW / (barCount*8)));
            const barW = Math.max(28, Math.floor((chartW - gap*(barCount+1)) / barCount));

            // find max
            const maxV = Math.max(...data, 1);

            // draw Y grid lines (0..max)
            ctx.strokeStyle = 'rgba(15,23,42,0.06)';
            ctx.lineWidth = 1;
            ctx.font = '12px Inter, Arial';
            ctx.fillStyle = '#475569';

            const ySteps = Math.min(5, Math.max(3, Math.ceil(maxV)));
            for(let s=0;s<=ySteps;s++){
                const vy = (s / ySteps) * maxV;
                const y = padding.top + chartH - (vy / maxV) * chartH;
                // grid
                ctx.beginPath();
                ctx.moveTo(padding.left, y);
                ctx.lineTo(padding.left + chartW, y);
                ctx.stroke();
                // label
                ctx.fillStyle = '#64748b';
                ctx.fillText(Math.round(vy), 6, y + 4);
            }

            // draw bars
            for(let i=0;i<barCount;i++){
                const val = data[i];
                const x = padding.left + gap + i * (barW + gap);
                const barH = (val / maxV) * chartH;
                const y = padding.top + chartH - barH;

                // color by heat
                const color = valueToHeatColor(val, maxV);
                // bar shadow
                ctx.fillStyle = color;
                ctx.beginPath();
                const radius = 6;
                roundRect(ctx, x, y, barW, barH, radius);
                ctx.fill();

                // value label top
                ctx.fillStyle = '#0f172a';
                ctx.font = '600 13px Inter, Arial';
                ctx.fillText(val, x + barW/2 - (ctx.measureText(val).width/2), y - 8);

                // x-axis labels rotated
                ctx.save();
                ctx.translate(x + barW/2, padding.top + chartH + 6);
                ctx.rotate(-Math.PI/4);
                ctx.fillStyle = '#334155';
                ctx.font = '12px Inter, Arial';
                const label = labels[i];
                wrapText(ctx, label, 0, 0, 120, 14);
                ctx.restore();
            }

            // axis line
            ctx.strokeStyle = 'rgba(15,23,42,0.08)';
            ctx.beginPath();
            ctx.moveTo(padding.left, padding.top + chartH);
            ctx.lineTo(padding.left + chartW, padding.top + chartH);
            ctx.stroke();

            // legend: create small color blocks for each KC (rendered separately below)
            buildLegend(maxV);
        }

        // utility: rounded rect
        function roundRect(ctx,x,y,w,h,r){
            const radius = Math.min(r, w/2, h/2);
            ctx.moveTo(x+radius,y);
            ctx.arcTo(x+w,y,x+w,y+h,radius);
            ctx.arcTo(x+w,y+h,x,y+h,radius);
            ctx.arcTo(x,y+h,x,y,radius);
            ctx.arcTo(x,y,x+w,y,radius);
            ctx.closePath();
        }

        // utility: wrap text for rotated label
        function wrapText(ctx, text, x, y, maxWidth, lineHeight) {
            const words = text.split(' ');
            let line = '';
            let test = '';
            let lineNum = 0;
            for(let n=0;n<words.length;n++){
                const word = words[n];
                test = line + word + ' ';
                const metrics = ctx.measureText(test);
                if(metrics.width > maxWidth && n > 0){
                    ctx.fillText(line, x, y + lineNum * lineHeight);
                    line = word + ' ';
                    lineNum++;
                } else {
                    line = test;
                }
            }
            if(line) ctx.fillText(line, x, y + lineNum * lineHeight);
        }

        // create legend DOM elements
        function buildLegend(maxV){
            const legendBox = document.getElementById('legendBox');
            legendBox.innerHTML = '';
            for(let i=0;i<labels.length;i++){
                const item = document.createElement('div');
                item.className = 'item';
                const dot = document.createElement('span');
                dot.className = 'dot';
                dot.style.background = valueToHeatColor(data[i], maxV);
                const text = document.createElement('span');
                text.style.color = '#334155';
                text.style.fontWeight = '600';
                text.style.fontSize = '13px';
                text.innerText = labels[i] + ' — ' + data[i];
                item.appendChild(dot);
                item.appendChild(text);
                legendBox.appendChild(item);
            }
        }

        // download canvas as PNG (includes right panel screen grab)
        document.getElementById('downloadBtn').addEventListener('click', function(){
            // create temporary canvas summarizing chart + side summary
            const exportCanvas = document.createElement('canvas');
            const w = 1000, h = 600;
            exportCanvas.width = w * devicePixelRatio;
            exportCanvas.height = h * devicePixelRatio;
            const ectx = exportCanvas.getContext('2d');
            ectx.setTransform(devicePixelRatio,0,0,devicePixelRatio,0,0);

            // background
            ectx.fillStyle = '#f5f7fb';
            ectx.fillRect(0,0,w,h);

            // draw current chart (scaled)
            // we will draw the existing canvas into export
            const tempImg = new Image();
            tempImg.onload = function(){
                // draw chart area on left
                const chartW = 640, chartH = 420;
                ectx.fillStyle = '#fff';
                ectx.fillRect(20,20,chartW,chartH);
                ectx.drawImage(canvas, 20, 20, chartW, chartH);

                // draw right summary (score + kc list)
                ectx.fillStyle = '#fff';
                ectx.fillRect(680,20,300,420);

                ectx.fillStyle = '#111827';
                ectx.font = '700 20px Inter, Arial';
                ectx.fillText('Skor: {{ $latest->score }} / {{ $latest->total }}', 700, 60);

                ectx.font = '600 14px Inter, Arial';
                ectx.fillStyle = '#475569';
                ectx.fillText('Analisis Kesalahan:', 700, 100);

                let y = 130;
                const kcKeys = Object.keys(kcInfo);
                for(let i=0;i<kcKeys.length;i++){
                    const name = kcInfo[kcKeys[i]];
                    const val = data[i];
                    ectx.fillStyle = '#0f172a';
                    ectx.font = '600 13px Inter, Arial';
                    ectx.fillText('• ' + name + ' — ' + val, 700, y);
                    y += 22;
                }

                // save to PNG
                const link = document.createElement('a');
                link.download = 'diagnosis-{{ auth()->user()->id }}-{{ \Carbon\Carbon::now()->format('YmdHis') }}.png';
                link.href = exportCanvas.toDataURL('image/png');
                link.click();
            };
            // draw existing canvas to temporary image by toDataURL
            tempImg.src = canvas.toDataURL('image/png');
        });

        document.getElementById('backBtn').addEventListener('click', function(){
            window.location.href = '/student/home';
        });

        // helpers for resize
        window.addEventListener('resize', function(){
            // throttle
            clearTimeout(window._resizeTimer);
            window._resizeTimer = setTimeout(resizeCanvas, 120);
        });

        // initial canvas size (CSS sets height) : set pixel ratio
        // set canvas height from computed style
        function initCanvasDimensions(){
            const box = canvas.getBoundingClientRect();
            // ensure height exists; if 0, set default
            if(!box.height) {
                canvas.style.height = '320px';
            }
            resizeCanvas();
        }

        // call init
        initCanvasDimensions();

        // expose draw/resizing for debugging
        window._kcData = {labels: labels, data: data};
    })();
</script>
</body>
</html>
