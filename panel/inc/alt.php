</div>
</div>
<div id="toast" class="toast"></div>
<script>
function bildir(m, ok) {
  var t = document.getElementById('toast');
  t.textContent = (ok ? 'OK ' : 'HATA ') + m;
  t.style.background = ok ? '#1f7a45' : '#a03030';
  t.classList.add('goster');
  setTimeout(function () { t.classList.remove('goster'); }, 2400);
}
</script>
</body>
</html>
