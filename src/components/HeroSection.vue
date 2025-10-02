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
import couple from '@/assets/couple.webp';
import flower_orange from '@/assets/img/flower_orange.webp';
import flower_pink from '@/assets/img/flower_pink.webp';
import flower_purple from '@/assets/img/flower_purple.webp';
import flower_white from '@/assets/img/flower_white.webp';
import flower_yellow from '@/assets/img/flower_yellow.webp';

// Flower images
const flowerSrc = [
  flower_orange,
  flower_pink,
  flower_pink,
  flower_pink,
  flower_purple,
  flower_white,
  flower_white,
  flower_white,
  flower_white,
  flower_white,
  flower_yellow,
  flower_yellow,
  flower_yellow,
];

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

function getCircleParams(adjust = 1) {
  const rect = canvas.value.getBoundingClientRect();
  const centerX = rect.width / 2;
  const centerY = rect.height / 2;
  const isMobile = rect.width < rect.height;
  const baseRadius = isMobile ? rect.width * 0.5 : rect.height * 0.45;
  return { centerX, centerY, radius: baseRadius * adjust };
}

function isMobile() {
  const rect = canvas.value.getBoundingClientRect();
  return rect.width < rect.height;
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

function isTooClose(x, y, minDist = 60) {
  return flowers.some(f => Math.hypot(f.x - x, f.y - y) < minDist);
}

function spawnAt(x, y) {
  if (flowers.length >= 100 || isTooClose(x, y)) return;
  flowers.push(createFlower({ x, y }));
}

function spawnRandomFlower() {
  const { centerX, centerY, radius } = getCircleParams(isMobile() ? 1.5 : 1.15);
  const angle = Math.random() * 2 * Math.PI;
  spawnAt(centerX + radius * Math.cos(angle), centerY + radius * Math.sin(angle));
}

function spawnFlowerCrown() {
  const { centerX, centerY, radius } = getCircleParams(1.5);
  for (let i = 0; i < 30; i++) {
    const angle = (i / 30) * 2 * Math.PI;
    spawnAt(centerX + radius * Math.cos(angle), centerY + radius * Math.sin(angle));
  }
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
    //spawnFlowerCrown();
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

