<template>
  <section class="bg-cream relative">
    <div class="
      grid grid-cols-2 md:grid-cols-[1fr_minmax(auto,520px)_1fr]
      gap-y-12 md:gap-0
      pt-24 pb-48 
      px-6 md:px-0 xl:px-12">
      <div class="grid items-end relative">
        <img :src="sketchbook" class="absolute -bottom-24 md:-bottom-32 right-0 md:min-w-48 w-72" alt=""/>
        <img :src="coffee" class="relative xl:static -left-12 md:min-w-48 w-72" alt=""/>
      </div>
      <div class="order-first col-span-full md:col-auto md:order-[unset]">
        <div class="text-center">
          <h2 class="animate-boil font-kansas font-bold text-5xl lg:text-6xl mb-4 leading-none text-raspberry">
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
        <form class="mt-4 flex flex-col gap-4" @submit.prevent="submit">
          <div class="flex gap-4">
            <label for="first_name" class="w-full">
              <span class="text-slate font-medium">{{ $t(`form.fields.firstName`) }}</span>
              <InputElement v-model="firstName" type="text" />
            </label>
            <label for="last_name" class="w-full">
              <span class="text-slate font-medium">{{ $t(`form.fields.lastName`) }}</span>
              <InputElement v-model="lastName" type="text" />
            </label>
          </div>
          <div>
            <label for="email" class="w-full">
              <span class="text-slate font-medium">{{ $t(`form.fields.email`) }}</span>
              <InputElement v-model="email" type="text" />
            </label>
          </div>
          <fieldset class="text-center">
            <legend class="text-slate font-medium">{{ $t(`form.fields.attending`) }}</legend>
            <label for="attending_yes">
              <input 
                v-model="attending"
                type="radio"
                id="attending_yes"
                value="yes"
                name="attending"/>
              {{ $t(`form.attending.yes`) }}
            </label>
            <label for="attending_no">
              <input 
                v-model="attending"
                type="radio"
                id="attending_no"
                value="no"
                name="attending"/>
              {{ $t(`form.attending.no`) }}
            </label>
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
                      :id="`meal_${meal}`"
                      :value="meal"/>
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
            :disabled="submitIsDisabled"
            class="px-6 py-4 bg-raspberry text-white w-full cursor-pointer">
            Submit
          </button>
        </form>
        <p 
          v-if="responseMessage"
          class="mt-4 p-4 border rounded"
          :class="responseIsSuccess ? 'border-green-400  bg-green-100 text-green-600' : 'border-red-300  bg-red-100 text-red-500'">
          {{ responseMessage }}
        </p>
      </div>
      <div class="grid items-end justify-end relative">
        <img :src="cake" class="relative xl:static -right-12 md:min-w-48 w-72" alt=""/>
        <img :src="tulips" class="absolute -bottom-24 md:-bottom-32 left-0 md:min-w-48 w-72" alt=""/>
      </div>
    </div>
  </section>
</template>
<script setup>
import InputElement from './InputElement.vue'
import { ref, computed, watch, useTemplateRef, nextTick } from 'vue'
import { useI18n } from 'vue-i18n'
import cake from '@/assets/cake.png'
import coffee from '@/assets/coffee.png'
import sketchbook from '@/assets/sketchbook.png'
import tulips from '@/assets/tulips.png'

// UI Properties

const { t } = useI18n();

const heading = computed(() => {
  return t('rsvp.heading').split(" ");
})

const submitIsDisabled = ref(false);
const responseMessage = ref('');
const responseIsSuccess = ref(null);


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
  submitIsDisabled.value = true;

  const formData = new FormData();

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

  if (data.status === "success") {
    // Set localized message
    responseIsSuccess.value = true;
    responseMessage.value = t('form.success');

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
    responseMessage.value = t('form.error');
  }

  submitIsDisabled.value = false;
}
</script>