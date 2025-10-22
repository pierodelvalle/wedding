<template>
  <section class="bg-cream-light relative">
    <div class="
      grid grid-cols-2 md:grid-cols-[1fr_minmax(auto,520px)_1fr]
      gap-y-12 md:gap-0
      pt-24 pb-36 md:pb-48 
      px-6 md:px-0 xl:px-12
      max-w-[1600px] min-h-[100svh] m-auto
      relative z-10">
      <div class="grid items-end relative">
        <img :src="sketchbook" class="absolute -bottom-24 md:-bottom-32 right-0 md:min-w-48 w-72" alt=""/>
        <img :src="coffee" class="relative xl:static -left-12 md:min-w-48 w-72" alt=""/>
      </div>
      <div class="order-first col-span-full md:col-auto md:order-[unset]">
        <div class="text-center">
          <h2 class="animate-boil font-kansas italic font-bold text-5xl lg:text-6xl mb-4 leading-none text-raspberry">
            <div class="flex gap-x-4 justify-center flex-wrap">
              <div 
                v-for="(w, i) in heading"
                class="flex flex-nowrap">
                <span
                  v-for="(ch, j) in w"
                  :key="`${ch}-${w}-${$i18n.locale}`"
                  class="inline-block"
                  data-aos="fade-up"
                  data-aos-once="true"
                  :data-aos-delay="(j * 50) + (i === 0 ? 0 : heading[i - 1].length * 50)">
                  {{ ch }}
                </span>
              </div>
            </div>
          </h2>
          <p>Call us at 548 994 3848. Not on wedding day tho.</p>
        </div>
        <form v-if="!responseIsSuccess" class="mt-4 flex flex-col gap-4" @submit.prevent="submit">
          <div class="flex gap-4 my-4">
            <label for="first_name" class="w-full">
              <span 
                class="font-medium block absolute transition-all -z-10"
                :class="firstName || firstNameIsFocused ? '-mt-6' : 'mt-2 ml-3'">
                {{ $t(`form.fields.firstName`) }}
              </span>
              <InputElement
                v-model="firstName"
                type="text"
                required
                @focus="firstNameIsFocused = true"
                @blur="firstNameIsFocused = false" />
            </label>
            <label for="last_name" class="w-full">
              <span 
                class="font-medium block absolute transition-all -z-10"
                :class="lastName || lastNameIsFocused ? '-mt-6' : 'mt-2 ml-3'">
                {{ $t(`form.fields.lastName`) }}
              </span>
              <InputElement
                v-model="lastName"
                type="text"
                required
                @focus="lastNameIsFocused = true"
                @blur="lastNameIsFocused = false" />
            </label>
          </div>
          <div>
            <label for="email" class="w-full">
              <span 
                class="font-medium block absolute transition-all -z-10"
                :class="email || emailIsFocused ? '-mt-6' : 'mt-2 ml-3'">
                {{ $t(`form.fields.email`) }}
              </span>
              <InputElement
                v-model="email"
                type="email"
                required
                @focus="emailIsFocused = true"
                @blur="emailIsFocused = false" />
            </label>
          </div>
          <fieldset class="text-center">
            <legend class="font-medium">{{ $t(`form.fields.attending`) }}</legend>
            <div class="flex gap-1 mt-2">
              <label
                for="attending_yes"
                class="h-12 flex items-center justify-center w-full cursor-pointer border"
                :class="attending === 'yes' ? 'border-raspberry bg-rose': 'border-seashell hover:bg-rose hover:border-raspberry'">
                <input 
                  v-model="attending"
                  type="radio"
                  id="attending_yes"
                  value="yes"
                  class="h-0 w-0 focus:outline-none"
                  name="attending" required/>
                {{ $t(`form.attending.yes`) }}
              </label>
              <label
                for="attending_no"
                class="h-12 flex items-center justify-center w-full cursor-pointer border"
                :class="attending === 'no' ? 'border-raspberry bg-rose': 'border-seashell hover:bg-rose hover:border-raspberry'">
                <input 
                  v-model="attending"
                  type="radio"
                  id="attending_no"
                  value="no"
                  class="h-0 w-0 focus:outline-none"
                  name="attending"/>
                {{ $t(`form.attending.no`) }}
              </label>
            </div>
          </fieldset>
          <Transition>  
            <template v-if="attending === 'yes'">
              <fieldset ref="meal-section">
                <legend class="text-slate font-medium mb-2">
                  {{ $t(`form.fields.meal`) }}
                </legend>
                <template
                  v-for="meal in mealOptions"
                  :key="meal">
                  <label :for="`meal_${meal}`" class="block mb-2">
                    <input 
                      v-model="mealSelection" 
                      type="radio"
                      required
                      :id="`meal_${meal}`"
                      :value="meal"
                      name="mealSelection"/>
                    {{ $t(`form.meal.${meal}`) }}
                  </label>
                </template>
              </fieldset>
            </template>
          </Transition>
          <Transition>
            <template v-if="mealSelection && attending === 'yes'">
              <fieldset ref="restriction-section">
                <legend class="text-slate font-medium mb-2">
                  {{ $t(`form.fields.restrictions`) }}
                </legend>
                <div
                    v-for="restrictions in restrictionsOptions"
                    class="flex gap-2 mb-2"
                    :key="restrictions">
                    <label
                      :for="`restrictions_${restrictions}`"
                      class="block">
                      <input 
                        v-model="restrictionSelection" 
                        type="checkbox" 
                        :id="`restrictions_${restrictions}`" 
                        :value="restrictions"/>
                      {{ $t(`form.restrictions.${restrictions}`) }}
                    </label>
                    <div 
                      v-if="restrictions === 'others' && restrictionSelection.includes('others')">
                      <input 
                        v-model="restrictionOtherField"
                        class="bg-white border-melon border" 
                        type="text"
                        placeholder=""/>
                    </div>
                </div>
              </fieldset>
            </template>
          </Transition>
          <button 
            :disabled="isLoading"
            class="px-6 py-4 w-full transition-all"
            :class="isLoading ? 'bg-seashell cursor-not-allowed' : 'bg-raspberry hover:bg-scarlet text-white cursor-pointer'">
            <template v-if="isLoading">{{ $t(`form.button.waiting`) }}</template>
            <template v-else>{{ $t(`form.button.ready`) }}</template>
          </button>
          <p 
            v-if="responseMessage"
            class="mt-4 p-4 border rounded"
            :class="responseIsSuccess ? 'border-green-400  bg-green-100 text-green-600' : 'border-red-300  bg-red-100 text-red-500'">
            {{ responseMessage }}
          </p>
        </form>
        <div v-else>
          {{ $t(`form.success`) }}
        </div>
      </div>
      <div class="grid items-end justify-end relative">
        <img :src="cake" class="relative xl:static -right-12 md:min-w-48 w-72" alt=""/>
        <img :src="tulips" class="absolute -bottom-24 md:-bottom-32 left-0 md:min-w-48 w-72" alt=""/>
      </div>
    </div>
    <svg class="fill-cream-dark absolute bottom-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1920 190">
      <path d="M1919.93,3.1c-7.74-3.44-16.8-4.17-25.58-1.42-18.63,5.82-29.36,25.18-23.9,43.48-5.53-18.28-25.14-28.53-43.87-23.14-18.72,5.39-29.86,24.49-24.82,42.91-5.11-18.4-24.47-29.09-43.28-24.14-18.81,4.96-30.35,23.8-25.73,42.33-4.7-18.51-23.78-29.64-42.68-25.12-18.89,4.53-30.83,23.1-26.63,41.73-4.28-18.61-23.09-30.18-42.06-26.08-18.96,4.1-31.3,22.39-27.52,41.11-3.86-18.7-22.39-30.69-41.42-27.03-19.03,3.67-31.76,21.68-28.4,40.48-3.44-18.79-21.68-31.19-40.77-27.96-19.09,3.24-32.21,20.95-29.27,39.82-3.02-18.86-20.96-31.67-40.1-28.87-19.14,2.81-32.64,20.22-30.12,39.15-2.59-18.92-20.23-32.13-39.41-29.77-19.18,2.37-33.06,19.48-30.97,38.47-2.17-18.97-19.49-32.58-38.72-30.64-19.22,1.94-33.47,18.74-31.8,37.76-1.75-19.02-18.75-33.01-38-31.5-19.25,1.51-33.86,17.98-32.62,37.04-1.32-19.05-18-33.42-37.27-32.35-19.27,1.08-34.24,17.22-33.43,36.3-.89-19.08-17.25-33.81-36.53-33.17-19.29.65-34.61,16.45-34.23,35.54-.47-19.09-16.48-34.19-35.78-33.98-19.29.22-34.97,15.67-35.01,34.77-.04-19.1-15.71-34.55-35.01-34.77-19.29-.21-35.31,14.89-35.78,33.98.39-19.09-14.94-34.89-34.23-35.54-19.29-.64-35.64,14.09-36.53,33.17.81-19.08-14.16-35.22-33.43-36.3-19.27-1.07-35.96,13.29-37.27,32.35,1.24-19.06-13.37-35.53-32.62-37.04-19.25-1.51-36.26,12.48-38,31.5,1.67-19.03-12.58-35.82-31.8-37.76,0,0,0,0,0,0-19.22-1.94-36.55,11.67-38.72,30.64,2.09-18.98-11.78-36.09-30.97-38.47h0c-19.18-2.37-36.82,10.84-39.41,29.77,2.52-18.93-10.98-36.35-30.12-39.15-19.14-2.8-37.08,10.01-40.1,28.87,2.94-18.87-10.18-36.59-29.27-39.82,0,0,0,0,0,0-19.09-3.23-37.33,9.17-40.77,27.96,3.36-18.8-9.37-36.81-28.4-40.48h0c-19.03-3.66-37.56,8.33-41.42,27.03,3.78-18.72-8.56-37.01-27.52-41.11h0c-18.96-4.09-37.78,7.47-42.06,26.08,4.2-18.63-7.74-37.2-26.63-41.73,0,0,0,0,0,0-18.89-4.52-37.98,6.61-42.68,25.12,4.62-18.53-6.92-37.37-25.73-42.33-18.81-4.95-38.17,5.74-43.28,24.14,5.04-18.42-6.1-37.52-24.82-42.91h0c-18.72-5.39-38.34,4.86-43.87,23.14C55.03,26.85,44.3,7.5,25.67,1.68h0C16.86-1.08,7.76-.33,0,3.14v186.86h1920l-.07-186.9Z"/>
    </svg>
  </section>
</template>
<script setup>
import InputElement from './InputElement.vue'
import { ref, computed, watch, useTemplateRef, nextTick } from 'vue'
import { useI18n } from 'vue-i18n'
import confetti from 'canvas-confetti'
import cake from '@/assets/cake.png'
import coffee from '@/assets/coffee.png'
import sketchbook from '@/assets/sketchbook.png'
import tulips from '@/assets/tulips.png'

// UI Properties

const { t } = useI18n();

const heading = computed(() => {
  return t('rsvp.heading').split(" ");
})

const isLoading = ref(false);
const responseMessage = ref('');
const responseIsSuccess = ref(null);


const firstNameIsFocused = ref(false);
const lastNameIsFocused = ref(false);
const emailIsFocused = ref(false);


// Form Data

const firstName = ref('')
const lastName = ref('')
const email = ref('')
const mealSelection = ref(null)
const mealOptions = ref([
  'weiner-schnitzel',
  'chicken-breast',
  'ravioli',
])
const restrictionSelection = ref([])
const restrictionOtherField = ref('')
const restrictionsOptions = ref([
  'vegan',
  'vegetarian',
  'dairy-free',
  'gluten-free',
  'others',
])
const attending = ref(null)

const mealSection = useTemplateRef('meal-section');
const restrictionSection = useTemplateRef('restriction-section');

watch(attending, async (newValue, oldValue) => {
  if (newValue === 'yes') {
    await nextTick()
    mealSection.value?.scrollIntoView({ behavior: 'smooth' })
  }
})

watch(mealSelection, async (newValue, oldValue) => {
  if (oldValue === null && newValue) {
    await nextTick()
    restrictionSection.value?.scrollIntoView({ behavior: 'smooth' })
  }
})

async function submit() {
  isLoading.value = true;

  const formData = new FormData();

  console.log(restrictionOtherField.value);

  formData.append('firstName', firstName.value);
  formData.append('lastName', lastName.value);
  formData.append('email', email.value);
  formData.append('attending', attending.value);
  formData.append('mealSelection', mealSelection.value);
  formData.append('restrictionSelection', restrictionSelection.value);
  formData.append('restrictionOtherField', restrictionOtherField.value);

  const res = await fetch('https://api.hanawase.com/wedding/submit.php', {
    method: 'POST',
    body: formData,
  })

  const data = await res.json();

  console.log(data);

  if (data.status === "success") {
    // Set localized message
    responseIsSuccess.value = true;
    responseMessage.value = t('form.message.success');

    // Fire confetti
    confetti({
      particleCount: 100,
      spread: 70,
      origin: { y: 0.6 },
      colors: ['#FF9494', '#FFB4B4', '#B1B2FF', '#AAC4FF']
    });

    setTimeout(() => {
      confetti({
        particleCount: 50,
        angle: 60,
        spread: 55,
        origin: { x: 0 }
      });
      confetti({
        particleCount: 50,
        angle: 120,
        spread: 55,
        origin: { x: 1 }
      });
    }, 250);

    // Reset fields
    firstName.value = "";
    lastName.value = "";
    email.value = "";
    attending.value = null;
    mealSelection.value = null;
    restrictionSelection.value = [];
    restrictionOtherField.value = "";

  } else {
    responseIsSuccess.value = false;
    responseMessage.value = t('form.message.error');
  }

  isLoading.value = false;
}
</script>