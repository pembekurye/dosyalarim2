*{margin:0;padding:0;box-sizing:border-box}
body{background:#0d1320;color:#c9d3e0;font-family:var(--font-body);min-height:100vh}
.yan{position:fixed;inset:0 auto 0 0;width:210px;background:#131b29;border-right:1px solid #1f2a3d;padding:18px 14px;display:flex;flex-direction:column;gap:4px;transform:translateX(-100%);transition:.2s;z-index:40}
body.yan-ac .yan{transform:none}
.yan-logo{display:flex;align-items:center;gap:8px;margin-bottom:18px;font-weight:600;color:#e7ecf3}
.yan-logo img{width:24px;height:24px}
.yan-link{padding:9px 11px;border-radius:7px;color:#93a3b8;text-decoration:none;font-size:13px}
.yan-link.aktif{background:#1d2a3f;color:#e7ecf3}
.yan-link.cikis{margin-top:auto;color:#e0857f}
.arka{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:35}
body.yan-ac .arka{display:block}
.ust{display:flex;align-items:center;gap:10px;background:#131b29;border-bottom:1px solid #1f2a3d;padding:11px 14px;position:sticky;top:0;z-index:20}
.menu-btn{background:none;border:1px solid #253450;color:#c9d3e0;border-radius:6px;padding:4px 9px;font-size:15px}
.kim{margin-left:auto;font-size:12px;color:#66788f}
.icerik{padding:16px 14px 40px}
h1,h2{font-family:var(--font-gov)}
.kart{background:#131b29;border:1px solid #1f2a3d;border-radius:10px;padding:16px;margin-bottom:14px}
.kart h2{font-size:14px;margin-bottom:12px;color:#e7ecf3}
.istatistik{display:grid;grid-template-columns:repeat(2,1fr);gap:10px;margin-bottom:14px}
.ist{background:#131b29;border:1px solid #1f2a3d;border-radius:10px;padding:14px}
.ist b{display:block;font-size:22px;color:#e7ecf3}
.ist span{font-size:11px;color:#66788f}
input,select{width:100%;background:#0f1724;border:1px solid #253450;border-radius:7px;padding:9px 10px;color:#e7ecf3;font-size:13px;margin-bottom:10px}
.btn{background:#1a5c96;border:0;border-radius:7px;padding:9px 14px;color:#fff;font-size:13px;cursor:pointer}
.btn--kirmizi{background:#a03030}
.btn--gri{background:#253450}
table{width:100%;border-collapse:collapse;font-size:12px}
th,td{padding:8px 6px;text-align:left;border-bottom:1px solid #1f2a3d}
th{color:#66788f;font-weight:600;font-size:11px}
td{color:#aebbcc}
.mono{font-family:monospace;color:#e7ecf3}
.toast{position:fixed;bottom:18px;left:50%;transform:translate(-50%,80px);background:#1f7a45;color:#fff;padding:11px 18px;border-radius:8px;font-size:13px;transition:.25s;z-index:60}
.toast.goster{transform:translate(-50%,0)}
@media(min-width:900px){
  .yan{transform:none}
  .arka{display:none!important}
  .govde{margin-left:210px}
  .menu-btn{display:none}
  .istatistik{grid-template-columns:repeat(4,1fr)}
  .icerik{padding:22px 26px 60px}
}
