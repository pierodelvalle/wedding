<template>
  <canvas ref="canvas" class="w-full h-full pointer-events-none z-50 bg-green-100"></canvas>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';

const flowerImage = new Image();
flowerImage.src = 'https://placehold.co/100/pink/ffffff?text=Flower'; 

const canvas = ref(null);
let ctx;
let flowers = [];
let animationFrame;
let lastSpawn = 0;

function resizeCanvas() {
  canvas.value.width = window.innerWidth;
  canvas.value.height = window.innerHeight;
}

function drawFlower(flower) {
  ctx.save();
  ctx.translate(flower.x, flower.y);
  ctx.rotate(flower.rotation);
  ctx.globalAlpha = flower.opacity;

  const size = flower.size;
  ctx.drawImage(flowerImage, -size / 2, -size / 2, size, size);

  ctx.restore();
}

function animate() {
  ctx.clearRect(0, 0, canvas.value.width, canvas.value.height);
  flowers.forEach(f => {
    if (f.size < f.maxSize) f.size += 0.5;
    else f.opacity -= 0.02;
    drawFlower(f);
  });
  flowers = flowers.filter(f => f.opacity > 0);
  animationFrame = requestAnimationFrame(animate);
}

function onMouseMove(e) {
  const now = performance.now();
  if (now - lastSpawn < 50) return;
  lastSpawn = now;

  flowers.push({
    x: e.clientX,
    y: e.clientY,
    size: 0,
    maxSize: 100 + Math.random() * 10,
    rotation: Math.random() * 2 * Math.PI,
    opacity: 1
  });
}

onMounted(() => {
  ctx = canvas.value.getContext('2d');
  resizeCanvas();
  window.addEventListener('resize', resizeCanvas);
  window.addEventListener('mousemove', onMouseMove);
  animate();
});

onUnmounted(() => {
  cancelAnimationFrame(animationFrame);
  window.removeEventListener('resize', resizeCanvas);
  window.removeEventListener('mousemove', onMouseMove);
});
</script>
