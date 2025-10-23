<template>
  <div class="relative w-full h-full">
    <div class="absolute w-full h-full text-center z-20 flex flex-col items-center justify-center pb-12" style="pointer-events: none;">
      <div class="max-w-xl px-4 h-full flex flex-col justify-center">
        <img class="object-contain max-h-[65%] w-full" :src="couple" alt=""/>
        <img class="object-contain max-h-[35%] w-full animate-boil" :src="lettering" alt=""/>
        <div class="hidden justify-center gap-2">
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
    <canvas ref="canvas" class="w-full h-[100svh] relative top-0 left-0 z-10"></canvas>
    <ScallopBorder class="-mb-1 fill-seashell absolute bottom-0 z-10" />
  </div>
</template>
<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import couple from '@/assets/couple.webp';
import lettering from '@/assets/lettering.png';
import flower_orange from '@/assets/img/flower_orange.webp';
import flower_pink from '@/assets/img/flower_pink.webp';
import flower_white from '@/assets/img/flower_white.webp';
import flower_yellow from '@/assets/img/flower_yellow.webp';

import ScallopBorder from './ScallopBorder.vue';

// Flower images
const flowerSrc = [
  flower_orange,
  flower_pink,
  flower_white,
  flower_yellow,
];
const flowerWeights = [0.1, 0.3, 0.3, 0.3];

function getRandomFlower() {
  const rand = Math.random();
  let cumulative = 0;

  for (let i = 0; i < flowerArray.length; i++) {
    cumulative += flowerWeights[i];
    if (rand < cumulative) {
      return flowerArray[i];
    }
  }
}

// Preload images
const flowerArray = flowerSrc.map(src => {
  const img = new Image();
  img.src = src;
  return img;
});

// Canvas + state
const canvas = ref(null);
let ctx;
let flowers = [];
let animationFrame;
let lastSpawn = 0;
let touchSpawnInterval = null;

// ---------- Helpers ----------

function resizeCanvas() {
  canvas.value.width = window.innerWidth;
  canvas.value.height = window.innerHeight;
  // Clear canvas. Leaving this commented will prevent flowers from de-spawning on touch devices.
  flowers = [];
}

function getCircleParams(adjust = 1.05) {
  const rect = canvas.value.getBoundingClientRect();
  const centerX = rect.width / 2;
  const centerY = rect.height / 2;
  const isMobile = rect.width < rect.height;
  const baseRadius = isMobile ? rect.width * 0.55 : rect.height * 0.45;
  return { centerX, centerY, radius: baseRadius * adjust };
}

function isMobile() {
  const rect = canvas.value.getBoundingClientRect();
  return rect.width < rect.height;
}

function createFlower({ x, y }) {
  const now = performance.now();
  const image = getRandomFlower();
  return {
    x,
    y,
    size: 0,
    maxSize: 50 + Math.random() * 60,
    rotation: Math.random() * 2 * Math.PI,
    rotationSpeed: (Math.random() - 0.5) * 0.05,
    opacity: 1,
    createdAt: now,
    lifespan: 8000 + Math.random() * 8000,
    image,
  };
}

function drawFlower(flower) {
  ctx.save();
  ctx.translate(flower.x, flower.y);
  ctx.rotate(flower.rotation);
  ctx.globalAlpha = flower.opacity;
  ctx.drawImage(flower.image, -flower.size / 2, -flower.size / 2, flower.size, flower.size);
  ctx.restore();
}

function updateFlower(f, now) {
  const age = now - f.createdAt;
  const lifespan = f.lifespan || 10000;

  if (age < 750) {
    // bounce grow
    const t = age / 750;
    const overshoot = 1.70158;
    const bounce = 1 + (overshoot + 1) * Math.pow(t - 1, 3) + overshoot * Math.pow(t - 1, 2);
    f.size = f.maxSize * bounce;
    f.opacity = 1;
    f.rotation += f.rotationSpeed;
  } else if (age < lifespan - 1000) {
    f.opacity = 1;
  } else if (age < lifespan) {
    f.opacity = 1 - (age - (lifespan - 1000)) / 1000;
  }

  return age < lifespan; // keep alive until its randomized lifespan
}

function isTooClose(x, y, minDist = 40) {
  return flowers.some(f => Math.hypot(f.x - x, f.y - y) < minDist);
}

function spawnAt(x, y) {
  if (flowers.length >= 200 || isTooClose(x, y)) return;
  flowers.push(createFlower({ x, y }));
}

function spawnRandomFlower() {
  const rect = canvas.value.getBoundingClientRect();
  const { centerX, centerY, radius } = getCircleParams(isMobile() ? 1.5 : 1.15);

  // try a few times to pick a random point outside the circle (rejection sampling)
  const maxAttempts = 20;
  for (let i = 0; i < maxAttempts; i++) {
    const x = Math.random() * rect.width;
    const y = Math.random() * rect.height;
    if (Math.hypot(x - centerX, y - centerY) >= radius) {
      spawnAt(x, y);
      return;
    }
  }

  // fallback: if sampling failed, spawn on the circle's edge (just outside)
  const angle = Math.random() * Math.PI * 2;
  const fallbackRadius = radius + 10;
  spawnAt(centerX + fallbackRadius * Math.cos(angle), centerY + fallbackRadius * Math.sin(angle));
}

// ---------- Events ----------

function onMouseMove(e) {
  const now = performance.now();
  if (now - lastSpawn < 50) return;

  const rect = canvas.value.getBoundingClientRect();
  const spawnX = e.clientX - rect.left;
  const spawnY = e.clientY - rect.top;

  // Block spawns inside the circle
  const { centerX, centerY, radius } = getCircleParams();
  const dist = Math.hypot(spawnX - centerX, spawnY - centerY);
  if (dist < radius) return;

  spawnAt(spawnX, spawnY);
  lastSpawn = now;
}

function isTouchDevice() {
  return 'ontouchstart' in window || navigator.maxTouchPoints > 0;
}

// ---------- Loop ----------

function animate() {
  ctx.clearRect(0, 0, canvas.value.width, canvas.value.height);
  const now = performance.now();

  // update + draw flowers
  flowers = flowers.filter(f => updateFlower(f, now));
  flowers.forEach(drawFlower);

  animationFrame = requestAnimationFrame(animate);
}

// ---------- Lifecycle ----------

onMounted(() => {
  ctx = canvas.value.getContext('2d');
  resizeCanvas();
  window.addEventListener('resize', resizeCanvas);
  window.addEventListener('mousemove', onMouseMove);
  if (isTouchDevice()) {
    touchSpawnInterval = setInterval(spawnRandomFlower, 50);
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
