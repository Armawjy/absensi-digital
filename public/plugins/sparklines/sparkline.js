(function (root, factory) {
  if (typeof define === 'function' && define.amd) {
    define(factory);
  } else if (typeof exports === 'object') {
    module.exports = factory();
  } else {
    root.Sparkline = factory();
  }
}(window, function () {

  function extend(specific, general) {
    var obj = {};
    for (var key in general) {
      obj[key] = key in specific ? specific[key] : general[key];
    }
    return obj;
  }

  function Sparkline(element, options) {
    // ✅ Tambahkan pengecekan elemen
    if (!element) {
      console.error("❌ Sparkline error: elemen target tidak ditemukan!");
      return;
    }

    this.element = element;
    this.options = extend(options || {}, Sparkline.options);

    this.element.innerHTML = "<canvas></canvas>";
    this.canvas = this.element.querySelector("canvas");
    if (!this.canvas) {
      console.error("❌ Sparkline error: canvas gagal dibuat.");
      return;
    }

    this.context = this.canvas.getContext("2d");
    this.ratio = window.devicePixelRatio || 1;

    // Tooltip opsional
    if (this.options.tooltip) {
      this.canvas.style.position = "relative";
      this.canvas.onmousemove = showTooltip.bind(this);
    }
  }

  Sparkline.options = {
    width: 100,
    height: 50, // ✅ tambahkan default height biar tidak undefined
    lineColor: "black",
    lineWidth: 1.5,
    startColor: "transparent",
    endColor: "black",
    maxColor: "transparent",
    minColor: "transparent",
    minValue: null,
    maxValue: null,
    dotRadius: 2.5,
    tooltip: null,
    fillBelow: true,
    fillLighten: 0.5,
    startLine: false,
    endLine: false,
    minLine: false,
    maxLine: false,
    bottomLine: false,
    topLine: false,
    averageLine: false
  };

  Sparkline.init = function (element, options) {
    return new Sparkline(element, options);
  };

  Sparkline.draw = function (element, points, options) {
    if (!element) {
      console.warn("⚠️ Sparkline: elemen target tidak ditemukan saat draw()");
      return;
    }
    var sparkline = new Sparkline(element, options);
    if (sparkline && sparkline.draw) {
      sparkline.draw(points);
    }
    return sparkline;
  };

  function getY(minValue, maxValue, offsetY, height, index) {
    var range = maxValue - minValue;
    if (range === 0) {
      return offsetY + height / 2;
    } else {
      return (offsetY + height) - ((this[index] - minValue) / range) * height;
    }
  }

  function drawDot(radius, x1, x2, color, line, x, y) {
    this.context.beginPath();
    this.context.fillStyle = color;
    this.context.arc(x, y, radius, 0, Math.PI * 2, false);
    this.context.fill();
    drawLine.call(this, x1, x2, line, x, y);
  }

  function drawLine(x1, x2, style, x, y) {
    if (!style) return;
    this.context.save();
    this.context.strokeStyle = style.color || 'black';
    this.context.lineWidth = (style.width || 1) * this.ratio;
    this.context.globalAlpha = style.alpha || 1;
    this.context.beginPath();
    this.context.moveTo(style.direction !== 'right' ? x1 : x, y);
    this.context.lineTo(style.direction !== 'left' ? x2 : x, y);
    this.context.stroke();
    this.context.restore();
  }

  function showTooltip(e) {
    var x = e.offsetX || e.layerX || 0;
    var delta = ((this.options.width - this.options.dotRadius * 2) / (this.points.length - 1));
    var index = minmax(0, Math.round((x - this.options.dotRadius) / delta), this.points.length - 1);
    this.canvas.title = this.options.tooltip(this.points[index], index, this.points);
  }

  Sparkline.prototype.draw = function (points) {
    if (!this.canvas || !this.context) return;
    points = points || [];
    this.points = points.length ? points : [0, 0]; // ✅ pastikan selalu ada data

    this.canvas.width = this.options.width * this.ratio;
    this.canvas.style.width = this.options.width + 'px';

    var pxHeight = this.options.height || this.element.offsetHeight || 50; // ✅ fallback
    this.canvas.height = pxHeight * this.ratio;
    this.canvas.style.height = pxHeight + 'px';

    var lineWidth = this.options.lineWidth * this.ratio;
    var offsetX = Math.max(this.options.dotRadius * this.ratio, lineWidth / 2);
    var offsetY = Math.max(this.options.dotRadius * this.ratio, lineWidth / 2);
    var width = this.canvas.width - offsetX * 2;
    var height = this.canvas.height - offsetY * 2;

    var minValue = Math.min.apply(Math, points);
    var maxValue = Math.max.apply(Math, points);
    var bottomValue = this.options.minValue != undefined ? this.options.minValue : minValue;
    var topValue = this.options.maxValue != undefined ? this.options.maxValue : maxValue;

    var x = offsetX;
    var y = getY.bind(points, bottomValue, topValue, offsetY, height);
    var delta = width / (points.length - 1 || 1);

    var dot = drawDot.bind(this, this.options.dotRadius * this.ratio, offsetX, width + offsetX);

    this.context.save();
    this.context.strokeStyle = this.options.lineColor;
    this.context.lineWidth = lineWidth;
    this.context.lineCap = 'round';
    this.context.lineJoin = 'round';

    this.context.beginPath();
    this.context.moveTo(x, y(0));
    for (var i = 1; i < points.length; i++) {
      x += delta;
      this.context.lineTo(x, y(i));
    }
    this.context.stroke();
    this.context.restore();

    // Titik awal & akhir
    dot(this.options.startColor, this.options.startLine, offsetX, y(0));
    dot(this.options.endColor, this.options.endLine, offsetX + width, y(points.length - 1));
  }

  function minmax(a, b, c) {
    return Math.max(a, Math.min(b, c));
  }

  return Sparkline;
}));
x
