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
  const now = performance.now();

  flowers.forEach(f => {
    const age = now - f.createdAt;

    if (age < 1000) {
      f.size = (f.maxSize * age) / 1000;
      f.opacity = 1;
    }

    else if (age < 10000) {
      f.opacity = 1 - (age - 9000) / 1000;
    }

  });

  flowers = flowers.filter(f => now - f.createdAt < 10000);
  flowers.forEach(drawFlower);

  animationFrame = requestAnimationFrame(animate);
}

function onMouseMove(e) {
  const now = performance.now();
  if (now - lastSpawn < 50) return;

  // Avoid spawning if another flower is too close
  const isTooClose = flowers.some(flower => {
    const dx = flower.x - e.clientX;
    const dy = flower.y - e.clientY;
    const distance = Math.hypot(dx, dy);
    return distance < 50; // adjust spacing here
  });

  if (isTooClose) return;

  lastSpawn = now;

  flowers.push({
    x: e.clientX,
    y: e.clientY,
    size: 0,
    maxSize: 100 + Math.random() * 10,
    rotation: Math.random() * 2 * Math.PI,
    opacity: 1,
    createdAt: now,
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
