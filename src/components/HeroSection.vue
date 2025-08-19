<template>
  <div class="relative w-full h-full">
    <div class="absolute w-full h-full text-center z-20 flex flex-col items-center justify-center" style="pointer-events: none;">
      <div class="max-w-3xl">
        <img class="m-auto w-120 [@media(min-height:800px)]:w-140" :src="couple" alt=""/>
        <p class="mt-5 text-lg md:text-xl lg:text-2xl">{{ $t('hero.title') }}</p>
        <h1 
          class="
            font-sunday text-raspberry leading-tight text-5xl md:text-6xl lg:text-7xl 
            -mt-1 mb-6 flex items-center justify-center">
          <span class="inline-block">
            Nikki 
          </span>
          <span class="text-5xl mx-2">
            &
          </span>
          <span class="inline-block">
            Piero
          </span>
        </h1>
        <div class="flex justify-center gap-2">
          <a 
            href="#event" 
            class="inline-block bg-slate text-white rounded px-6 py-2"
            style="pointer-events: auto;">
            {{ $t('hero.nextButton') }}
          </a>
          <a 
            href="#rsvp" 
            class="inline-block bg-slate text-white rounded px-6 py-2"
            style="pointer-events: auto;">
            {{ $t('hero.rsvpButton') }}
          </a>
        </div>
      </div>
    </div>
    <canvas ref="canvas" class="w-full h-[100dvh] relative top-0 left-0 z-10 bg-rose"></canvas>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import couple from '@/assets/couple.png';
import flower_orange from '@/assets/img/flower_orange.webp';
import flower_pink from '@/assets/img/flower_pink.webp';
import flower_purple from '@/assets/img/flower_purple.webp';
import flower_white from '@/assets/img/flower_white.webp';
import flower_yellow from '@/assets/img/flower_yellow.webp';

// List flower image URLs
const flowerSrc = [
  //flower_orange,
  flower_pink,
  //flower_purple,
  flower_white,
  flower_yellow,
]

// Preload flower images
const flowerArray = flowerSrc.map(flower => {
  const img = new Image();
  img.src = flower;
  return img;
});

// Canvas setup
const canvas = ref(null);
let ctx;
let flowers = [];
let animationFrame;
let lastSpawn = 0;
let touchSpawnInterval = null;

// Refresh canvas size on window resize
function resizeCanvas() {
  canvas.value.width = window.innerWidth;
  canvas.value.height = window.innerHeight;
  // Clear canvas. Leaving this commented will prevent flowers from de-spawning on touch devices.
  flowers = [];
}

// Draw each flower
function drawFlower(flower) {
  ctx.save();
  ctx.translate(flower.x, flower.y);
  ctx.rotate(flower.rotation);
  ctx.globalAlpha = flower.opacity;

  const size = flower.size;
  ctx.drawImage(flower.image, -size / 2, -size / 2, size, size);

  ctx.restore();
}

function animate() {
  ctx.clearRect(0, 0, canvas.value.width, canvas.value.height);
  const now = performance.now();

  // Draw background circle
  const { width, height } = canvas.value;
  const isMobile = width < height; // portrait-ish heuristic
  const radius = isMobile ? width * 0.5 : height * 0.45;

  ctx.save();
  ctx.beginPath();
  ctx.arc(width / 2, height / 2, radius, 0, Math.PI * 2);
  ctx.fillStyle = "#fff0e2";
  ctx.fill();
  ctx.restore();

  // Update flowers
  flowers.forEach(f => {
    const age = now - f.createdAt;
    if (age < 750) {
      const t = age / 750;
      const overshoot = 1.70158;
      const overshootPlus = overshoot + 1;
      const bounce = 1 + overshootPlus * Math.pow(t - 1, 3) + overshoot * Math.pow(t - 1, 2);
      f.size = f.maxSize * bounce;
      f.opacity = 1;
      f.rotation += f.rotationSpeed;
    } else {
      if (age < 9000) {
        f.opacity = 1;
      } else if (age < 10000) {
        f.opacity = 1 - (age - 9000) / 1000;
      }
    }
  });

  // Delete old flowers
  flowers = flowers.filter(f => now - f.createdAt < 10000);
  flowers.forEach(drawFlower);

  animationFrame = requestAnimationFrame(animate);
}

function createFlower({ x, y }) {
  const now = performance.now();
  const image = flowerArray[Math.floor(Math.random() * flowerArray.length)];
  return {
    x,
    y,
    size: 0,
    maxSize: 50 + Math.random() * 100,
    rotation: Math.random() * 2 * Math.PI,
    rotationSpeed: (Math.random() - 0.5) * 0.05,
    opacity: 1,
    createdAt: now,
    image,
  };
}

function getCanvasCircleParams() {
  const rect = canvas.value.getBoundingClientRect();
  const centerX = rect.width / 2;
  const centerY = rect.height / 2;
  const radius = Math.min(rect.width, rect.height) * 0.5;
  return { rect, centerX, centerY, radius };
}

function spawnRandomFlower() {
  if (flowers.length >= 100) return;
  const { centerX, centerY, radius } = getCanvasCircleParams();
  const angle = Math.random() * 2 * Math.PI;

  const isTooClose = flowers.some(flower => {
    const dx = flower.x - spawnX;
    const dy = flower.y - spawnY;
    return Math.hypot(dx, dy) < 10;
  });

  if (isTooClose) return;

  const x = centerX + radius * Math.cos(angle);
  const y = centerY + radius * Math.sin(angle);
  flowers.push(createFlower({ x, y }));
}

function spawnFlowerCrown() {
  const { centerX, centerY, radius } = getCanvasCircleParams();
  for (let i = 0; i < 30; i++) {
    const angle = (i / 30) * 2 * Math.PI;

    const { width, height } = canvas.value;
    const isMobile = width < height;
    const adjustedRadius = isMobile ? radius * 1.5 : radius;

    const x = centerX + adjustedRadius * Math.cos(angle);
    const y = centerY + adjustedRadius * Math.sin(angle);
    flowers.push(createFlower({ x, y }));
  }
}

function onMouseMove(e) {
  const now = performance.now();
  const rect = canvas.value.getBoundingClientRect();
  if (now - lastSpawn < 50 || flowers.length >= 100) return;

  const spawnX = e.clientX - rect.left;
  const spawnY = e.clientY - rect.top;

  // prevent spawns inside the circle
  const { width, height } = canvas.value;
  const isMobile = width < height;
  const radius = isMobile ? width * 0.5 : height * 0.45;
  const dx = spawnX - width / 2;
  const dy = spawnY - height / 2;
  const dist = Math.hypot(dx, dy);
  if (dist < radius) return; // inside circle → block spawn

  // prevent flowers from spawning too close to eachother
  const isTooClose = flowers.some(flower => {
    const dx = flower.x - spawnX;
    const dy = flower.y - spawnY;
    return Math.hypot(dx, dy) < 60;
  });
  if (isTooClose) return;

  lastSpawn = now;

  flowers.push(createFlower({ x: spawnX, y: spawnY }));
}

function isTouchDevice() {
  return 'ontouchstart' in window || navigator.maxTouchPoints > 0;
}

onMounted(() => {
  ctx = canvas.value.getContext('2d');
  resizeCanvas();
  window.addEventListener('resize', resizeCanvas);
  window.addEventListener('mousemove', onMouseMove);
  if (isTouchDevice()) {
    spawnFlowerCrown();
    touchSpawnInterval = setInterval(() => {
      spawnRandomFlower();
    }, 1000); 
  }
  animate();
});

onUnmounted(() => {
  cancelAnimationFrame(animationFrame);
  window.removeEventListener('resize', resizeCanvas);
  window.removeEventListener('mousemove', onMouseMove);
  if (touchSpawnInterval) clearInterval(touchSpawnInterval);
});
</script>
