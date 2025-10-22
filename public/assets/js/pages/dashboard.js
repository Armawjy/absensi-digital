// dashboard.js

$(function () {

  // Pastikan jQuery & elemen map sudah siap
  setTimeout(function () {

    // === FIX UNTUK VECTOR MAP ===
    if ($('#world-map').length) {

      // Pastikan ukuran tidak undefined
      if ($('#world-map').width() === 0 || $('#world-map').height() === 0) {
        $('#world-map').css({
          width: '100%',
          height: '400px',
          minHeight: '400px',
          display: 'block'
        });
      }

      try {
        $('#world-map').vectorMap({
          map: 'usa_en',
          backgroundColor: 'transparent',
          regionStyle: {
            initial: {
              fill: '#e4e4e4',
              "fill-opacity": 1,
              stroke: 'none',
              "stroke-width": 0,
              "stroke-opacity": 1
            }
          }
        });
      } catch (err) {
        console.error('Vector Map failed:', err);
      }
    }

    // === FIX UNTUK SPARKLINE ===
    if ($.fn.sparkline) {
      try {
        var sparkline1 = new Sparkline($('#sparkline-1')[0], { width: 200, height: 50 });
        sparkline1.draw([5, 6, 7, 9, 9, 5, 3, 2, 2, 4, 6, 7]);
      } catch (err) {
        console.error('Sparkline error:', err);
      }
    }

    // === SUMMERNOTE, DATEPICKER, DLL ===
    if ($.fn.summernote) {
      $('.summernote').summernote({
        height: 200
      });
    }

    if ($.fn.daterangepicker) {
      $('#reservation').daterangepicker();
    }

    if ($.fn.datetimepicker) {
      $('#datetimepicker').datetimepicker({
        format: 'L'
      });
    }

  }, 300); // Delay agar DOM siap sepenuhnya
});
