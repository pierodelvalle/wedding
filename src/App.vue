<script setup>

import InputElement from './components/InputElement.vue'
import HeroSection from './components/HeroSection.vue'
import LanguageSwitch from './components/LanguageSwitch.vue'
import ConcordiaMap from './components/ConcordiaMap.vue'
import ScheduleSection from './components/ScheduleSection.vue'
import SaveToCalendar from './components/SaveToCalendar.vue'
import DraggableImage from './components/DraggableImage.vue'

import concordiaImage from './assets/img/concordia.jpeg'
import concordiaImage2 from './assets/img/concordia.webp'

import { ref, onMounted } from 'vue'

const firstName = ref('')
const lastName = ref('')
const email = ref('')
const mealSelection = ref('')
const mealOptions = ref([
  'weiner-schnitzel',
  'chicken-breast',
  'ravioli',
])
const attending = ref(null)

// Layout
const container = "max-w-6xl m-auto py-12 px-6 md:px-10";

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
      <feTurbulence id="turb" baseFrequency="0.02" numOctaves="2" seed="2" result="turb"/>
      <feDisplacementMap in2="turb" in="SourceGraphic" scale="4" xChannelSelector="R" yChannelSelector="G"/>
    </filter>
  </svg>

  <LanguageSwitch />
  
  <HeroSection />

  <main class="bg-raspberry text-cream">
    <div 
      class="flex gap-24 flex-col lg:flex-row"
      :class="[container]">
      <div class="flex flex-col md:flex-row gap-16 lg:flex-col">
        <div class="md:flex-1 lg:flex-none">
          <h2 class="animate-boil font-sunday text-5xl md:text-7xl mb-4 leading-tight">{{ $t('details.whereHeading') }}</h2>
          <div class="text-lg md:text-xl ">
            <p>Concordia Club</p>
            <p>429 Ottawa St S</p>
            <p>Kitchener, Ontario</p>
          </div>
          <a 
            href="https://maps.app.goo.gl/QLGRpkwHUYJ8BUKv8"
            class="inline-block mt-4 rounded bg-white text-slate py-2 px-5">See in Google Maps</a>
        </div>
        <div class="md:flex-1 lg:flex-none">
          <h2 class="animate-boil font-sunday text-5xl md:text-7xl mb-4 leading-tight">{{ $t('details.whenHeading') }}</h2>
          <div class="text-lg md:text-xl">
            <p>Saturday April 18th, 2026</p>
            <p>3:00 PM</p>
          </div>
          <SaveToCalendar />
        </div>
      </div>
      <div class="flex-1 relative min-h-[75vh]">
        <DraggableImage 
          :src="concordiaImage" 
          alt="Concordia Club" 
          :initialX="0" 
          :initialY="0"
          width="36rem" />
        <DraggableImage 
          :src="concordiaImage2" 
          alt="Concordia Club" 
          :initialX="0" 
          :initialY="0"
          width="36rem" />
      </div>
    </div>
  </main>
  <ScheduleSection />
  <ConcordiaMap />
  <div>
    <div :class="[container]">
      <h2 class="animate-boil font-sunday text-5xl lg:text-6xl mb-4 leading-tight text-raspberry">FAQ</h2>
    </div>
  </div>
  <div class="">
    <div
      class="lg:flex gap-8"
      :class="[container]">
      <div class="flex-1">
        <h2 class="animate-boil font-sunday text-5xl lg:text-6xl mb-4 leading-tight text-melon">{{ $t('rsvp.heading') }}</h2>
        <p>Call us at 548 994 3848. Not on wedding day tho.</p>
      </div>
      <form class="flex-1">
        <div class="flex gap-4">
          <label for="first_name" class="w-full">
            <span class="font-medium">{{ $t(`form.fields.firstName`) }}</span>
            <InputElement v-model="firstName" type="text" />
          </label>
          <label for="last_name" class="w-full">
            <span class="font-medium">{{ $t(`form.fields.lastName`) }}</span>
            <InputElement v-model="lastName" type="text" />
          </label>
        </div>
        <div>
          <label for="last_name" class="w-full">
            <span class="font-medium">{{ $t(`form.fields.email`) }}</span>
            <InputElement v-model="email" type="text" />
          </label>
        </div>
        <fieldset class="text-center">
          <legend class="font-medium">{{ $t(`form.fields.attending`) }}</legend>
          <label for="attending_yes">
            <input v-model="attending" type="radio" id="attending_yes" value="yes" name="attending"/>
            {{ $t(`form.attending.yes`) }}
          </label>
          <label for="attending_no">
            <input v-model="attending" type="radio" id="attending_no" value="no" name="attending"/>
            {{ $t(`form.attending.no`) }}
          </label>
        </fieldset>
        <template v-if="attending === 'yes'">
          <fieldset>
            <legend>
              <div class="font-medium">{{ $t(`form.fields.meal`) }}</div>
              <div class="italic">Includes a side of Roasted Garlic & Chive Mashed Potatoes with Red Cabbage</div>
            </legend>
            <template
              v-for="meal in mealOptions"
              :key="meal">
              <label :for="meal" class="block">
                <input v-model="mealSelection" type="radio" :id="`meal-${meal}`" :value="meal"/>
                {{ $t(`form.meal.${meal}`) }}
              </label>
            </template>
          </fieldset>
        </template>
        <button type="submit" class="px-6 py-4 bg-goldenrod w-full cursor-pointer">Submit</button>
      </form>
    </div>
  </div>
</template>
