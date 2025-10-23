<script setup>

import HeroSection from './components/HeroSection.vue'
import LanguageSwitch from './components/LanguageSwitch.vue'
import ConcordiaMap from './components/ConcordiaMap.vue'
import ContactSection from './components/ContactSection.vue'
import SaveToCalendar from './components/SaveToCalendar.vue'
import DraggableImage from './components/DraggableImage.vue'
import EventButton from './components/EventButton.vue'

import concordiaImage from './assets/img/concordia.jpeg'
import concordiaImage2 from './assets/img/concordia.webp'

import engagement1 from './assets/img/engagement-1.jpg'
import engagement2 from './assets/img/engagement-2.jpg'
import engagement3 from './assets/img/engagement-3.jpg'

import { ref, onMounted } from 'vue'

// Layout
const container = "max-w-6xl m-auto py-12 px-6 md:px-10";

let photoPosition = {};
if (window.innerWidth < 768) {
  photoPosition.first = { x: 100, y: 225 }
  photoPosition.second = { x: 15, y: 0,};
  photoPosition.third = { x: -65, y: -85 };
} else if (window.innerWidth < 1024) {
  photoPosition.first = { x: -25, y: -50 };
  photoPosition.second = { x: 100, y: 100,};
  photoPosition.third = { x: 560, y: 175 };
} else {
  photoPosition.first = { x: -30, y: -30 };
  photoPosition.second = { x: 75, y: 75,};
  photoPosition.third = { x: 550, y: 150 };
}

onMounted(() => {
  let frame = 0;
  function animateBoil() {
    const turb = document.getElementById('turb');
    // Update the seed once per second (assuming 60fps)
    if (turb && frame % 30 === 0) {
      turb.setAttribute('seed', frame);
    }
    frame++;
    requestAnimationFrame(animateBoil);
  }
  animateBoil();
});
</script>

<template>
  <svg width="0" height="0" style="position: absolute;">
    <filter id="boil">
      <feTurbulence id="turb" baseFrequency="0.02" numOctaves="2" seed="2" result="turb" />
      <feDisplacementMap in2="turb" in="SourceGraphic" scale="4" xChannelSelector="R" yChannelSelector="G" />
    </filter>
  </svg>

  <LanguageSwitch />

  <HeroSection />

  <main class="bg-seashell text-scarlet">
    <div class="flex gap-24 flex-col lg:flex-row" :class="[container]">
      <div class="flex flex-col md:flex-row gap-16 lg:flex-col justify-center">
        <div class="md:flex-1 lg:flex-none text-center lg:text-left">
          <h2 class="animate-boil text-raspberry font-kansas italic font-bold text-5xl md:text-6xl lg:text-7xl md:-ml-7 leading-none">
            {{ $t('details.where.title') }}
          </h2>
          <div class="text-lg md:text-xl font-light">
            <p>Concordia Club</p>
            <p>429 Ottawa St S</p>
            <p>Kitchener, Ontario</p>
          </div>
          <EventButton isLink href="https://maps.app.goo.gl/QLGRpkwHUYJ8BUKv8" target="_blank">
            {{ $t('details.saveToMaps') }}
          </EventButton>
        </div>
        <div class="md:flex-1 lg:flex-none text-center lg:text-left">
          <h2 class="animate-boil text-raspberry font-kansas italic font-bold text-5xl md:text-6xl lg:text-7xl md:-ml-7 leading-none">
            {{ $t('details.when.title') }}
          </h2>
          <div class="text-lg md:text-xl font-light">
            <p>{{ $t('details.when.date') }}</p>
            <p>{{ $t('details.when.time') }}</p>
          </div>
          <SaveToCalendar />
        </div>
      </div>
      <div class="flex-1 relative min-h-[75vh]">
        <div data-aos="fade-up" data-aos-delay="0" class="relative z-20">
          <DraggableImage 
            :src="engagement1" 
            alt="Concordia Club" 
            :initialX="photoPosition.first.x" 
            :initialY="photoPosition.first.y"
            class="w-64 md:w-[20rem]" />
        </div>
        <div data-aos="fade-up" data-aos-delay="100" class="relative">
          <DraggableImage 
            :src="engagement2" 
            alt="Concordia Club" 
            :initialX="photoPosition.second.x" 
            :initialY="photoPosition.second.y"
            class="w-96 md:w-[36rem]" />
        </div>
        <div data-aos="fade-up" data-aos-delay="200" class="relative z-20">
          <DraggableImage 
            :src="engagement3"
            alt="Concordia Club" 
            :initialX="photoPosition.third.x" 
            :initialY="photoPosition.third.y"
            class="w-64 md:w-[20rem]" />
        </div>
      </div>
    </div>
  </main>
  <ScheduleSection />
  <ConcordiaMap />
  <a
    class="bg-scarlet hover:bg-maroon transition-all text-white text-center block p-12 font-kansas font-italic font-bold text-3xl"
    href="https://www.myregistry.com/giftlist/nikkiandpiero"
    target="_blank">
    {{ $t('registry.button') }}
  </a>
  <ContactSection />
</template>
