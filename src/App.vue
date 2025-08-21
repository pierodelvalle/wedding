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
const mealSelection = ref(null)
const mealOptions = ref([
  'weiner-schnitzel',
  'chicken-breast',
  'ravioli',
])
const restrictionsSelection = ref([])
const restrictionsOtherField = ref('')
const restrictionsOptions = ref([
  'vegan',
  'vegetarian',
  'dairy-free',
  'gluten-free',
  'others',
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
  <div class="bg-cream-light">
    <div
      class="max-w-2xl m-auto py-12 px-6 md:px-10">
      <div class="text-center">
        <h2 class="animate-boil font-sunday text-5xl lg:text-6xl mb-4 leading-tight text-raspberry">{{ $t('rsvp.heading') }}</h2>
        <p>Call us at 548 994 3848. Not on wedding day tho.</p>
      </div>
      <form class="mt-4 flex flex-col gap-4">
        <div class="flex gap-4">
          <label for="first_name" class="w-full">
            <span class="text-slate">{{ $t(`form.fields.firstName`) }}</span>
            <InputElement v-model="firstName" type="text" />
          </label>
          <label for="last_name" class="w-full">
            <span class="text-slate">{{ $t(`form.fields.lastName`) }}</span>
            <InputElement v-model="lastName" type="text" />
          </label>
        </div>
        <div>
          <label for="last_name" class="w-full">
            <span class="text-slate">{{ $t(`form.fields.email`) }}</span>
            <InputElement v-model="email" type="text" />
          </label>
        </div>
        <fieldset class="text-center">
          <legend class="text-slate">{{ $t(`form.fields.attending`) }}</legend>
          <label for="attending_yes">
            <input v-model="attending" type="radio" id="attending_yes" value="yes" name="attending"/>
            {{ $t(`form.attending.yes`) }}
          </label>
          <label for="attending_no">
            <input v-model="attending" type="radio" id="attending_no" value="no" name="attending"/>
            {{ $t(`form.attending.no`) }}
          </label>
        </fieldset>
        <Transition>  
          <template v-if="attending === 'yes'">
            <fieldset>
              <legend class="text-slate mb-2">
                {{ $t(`form.fields.meal`) }}
              </legend>
              <template
                v-for="meal in mealOptions"
                :key="meal">
                <label :for="`meal_${meal}`" class="block mb-2">
                  <input v-model="mealSelection" type="radio" :id="`meal_${meal}`" :value="meal"/>
                  {{ $t(`form.meal.${meal}`) }}
                </label>
              </template>
            </fieldset>
          </template>
        </Transition>
        <Transition>
          <template v-if="mealSelection && attending === 'yes'">
            <fieldset>
              <legend class="text-slate mb-2">
                {{ $t(`form.fields.restrictions`) }}
              </legend>
              <div
                  v-for="restrictions in restrictionsOptions"
                  class="flex gap-2 mb-2"
                  :key="restrictions">
                  <label
                    :for="`restrictions_${restrictions}`"
                    class="block">
                    <input v-model="restrictionsSelection" type="checkbox" :id="`restrictions_${restrictions}`" :value="restrictions"/>
                    {{ $t(`form.restrictions.${restrictions}`) }}
                  </label>
                  <div v-if="restrictions === 'others' && restrictionsSelection.includes('others')">
                    <input class="bg-white border-melon border" type="text" placeholder=""/>
                  </div>
              </div>
            </fieldset>
          </template>
        </Transition>
        <button type="submit" class="px-6 py-4 bg-raspberry text-white w-full cursor-pointer">Submit</button>
      </form>
    </div>
  </div>
</template>
