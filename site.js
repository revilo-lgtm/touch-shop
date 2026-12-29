// Menu điện thoại: bấm nút để mở/đóng. Không có JavaScript thì menu luôn hiện.
(function () {
  var top = document.querySelector('.top'), btn = top && top.querySelector('.menu-btn');
  if (!btn) return;
  top.classList.add('js');
  function set(open) { top.classList.toggle('open', open); btn.setAttribute('aria-expanded', open); }
  btn.addEventListener('click', function () { set(!top.classList.contains('open')); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') set(false); });
})();
