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
    <canvas ref="canvas" class="w-full h-[100dvh] relative top-0 left-0 z-10"></canvas>
    <svg class="-mb-1 fill-raspberry absolute bottom-0 z-10" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1920 190">
      <path d="M1919.93,3.1c-7.74-3.44-16.8-4.17-25.58-1.42-18.63,5.82-29.36,25.18-23.9,43.48-5.53-18.28-25.14-28.53-43.87-23.14-18.72,5.39-29.86,24.49-24.82,42.91-5.11-18.4-24.47-29.09-43.28-24.14-18.81,4.96-30.35,23.8-25.73,42.33-4.7-18.51-23.78-29.64-42.68-25.12-18.89,4.53-30.83,23.1-26.63,41.73-4.28-18.61-23.09-30.18-42.06-26.08-18.96,4.1-31.3,22.39-27.52,41.11-3.86-18.7-22.39-30.69-41.42-27.03-19.03,3.67-31.76,21.68-28.4,40.48-3.44-18.79-21.68-31.19-40.77-27.96-19.09,3.24-32.21,20.95-29.27,39.82-3.02-18.86-20.96-31.67-40.1-28.87-19.14,2.81-32.64,20.22-30.12,39.15-2.59-18.92-20.23-32.13-39.41-29.77-19.18,2.37-33.06,19.48-30.97,38.47-2.17-18.97-19.49-32.58-38.72-30.64-19.22,1.94-33.47,18.74-31.8,37.76-1.75-19.02-18.75-33.01-38-31.5-19.25,1.51-33.86,17.98-32.62,37.04-1.32-19.05-18-33.42-37.27-32.35-19.27,1.08-34.24,17.22-33.43,36.3-.89-19.08-17.25-33.81-36.53-33.17-19.29.65-34.61,16.45-34.23,35.54-.47-19.09-16.48-34.19-35.78-33.98-19.29.22-34.97,15.67-35.01,34.77-.04-19.1-15.71-34.55-35.01-34.77-19.29-.21-35.31,14.89-35.78,33.98.39-19.09-14.94-34.89-34.23-35.54-19.29-.64-35.64,14.09-36.53,33.17.81-19.08-14.16-35.22-33.43-36.3-19.27-1.07-35.96,13.29-37.27,32.35,1.24-19.06-13.37-35.53-32.62-37.04-19.25-1.51-36.26,12.48-38,31.5,1.67-19.03-12.58-35.82-31.8-37.76,0,0,0,0,0,0-19.22-1.94-36.55,11.67-38.72,30.64,2.09-18.98-11.78-36.09-30.97-38.47h0c-19.18-2.37-36.82,10.84-39.41,29.77,2.52-18.93-10.98-36.35-30.12-39.15-19.14-2.8-37.08,10.01-40.1,28.87,2.94-18.87-10.18-36.59-29.27-39.82,0,0,0,0,0,0-19.09-3.23-37.33,9.17-40.77,27.96,3.36-18.8-9.37-36.81-28.4-40.48h0c-19.03-3.66-37.56,8.33-41.42,27.03,3.78-18.72-8.56-37.01-27.52-41.11h0c-18.96-4.09-37.78,7.47-42.06,26.08,4.2-18.63-7.74-37.2-26.63-41.73,0,0,0,0,0,0-18.89-4.52-37.98,6.61-42.68,25.12,4.62-18.53-6.92-37.37-25.73-42.33-18.81-4.95-38.17,5.74-43.28,24.14,5.04-18.42-6.1-37.52-24.82-42.91h0c-18.72-5.39-38.34,4.86-43.87,23.14C55.03,26.85,44.3,7.5,25.67,1.68h0C16.86-1.08,7.76-.33,0,3.14v186.86h1920l-.07-186.9Z"/>
    </svg>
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

  if (age < 750) {
    // bounce grow
    const t = age / 750;
    const overshoot = 1.70158;
    const bounce = 1 + (overshoot + 1) * Math.pow(t - 1, 3) + overshoot * Math.pow(t - 1, 2);
    f.size = f.maxSize * bounce;
    f.opacity = 1;
    f.rotation += f.rotationSpeed;
  } else if (age < 9000) {
    f.opacity = 1;
  } else if (age < 10000) {
    f.opacity = 1 - (age - 9000) / 1000;
  }

  return age < 10000; // keep alive?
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

  // // background circle
  // const { centerX, centerY, radius } = getCircleParams();
  // ctx.save();
  // ctx.beginPath();
  // ctx.arc(centerX, centerY, radius, 0, Math.PI * 2);
  // ctx.fillStyle = "#fff0e2";
  // ctx.fill();
  // ctx.restore();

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
    touchSpawnInterval = setInterval(spawnRandomFlower, 10);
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
