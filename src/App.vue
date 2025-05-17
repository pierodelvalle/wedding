<script setup>
import InputElement from './components/InputElement.vue'
import HeroSection from './components/HeroSection.vue'

import { ref } from 'vue'

const firstName = ref('')
const lastName = ref('')
const mealSelection = ref('')
const mealOptions = ref([
  { id: 'chicken', name: 'Chicken' },
  { id: 'fish', name: 'Fish' },
  { id: 'vegan', name: 'Vegan' }
])
const attending = ref(null)
</script>

<template>
  <HeroSection />

  <main class="bg-olive text-rose">
    <div class="max-w-7xl m-auto p-4" id="next">
      <h2 class="font-sunday text-5xl lg:text-6xl mb-4 leading-tight">{{ $t('details.whereHeading') }}</h2>
      <div>
        <p>Concordia Club</p>
        <p>429 Ottawa St S</p>
        <p>Kitchener, Ontario</p>
      </div>
      <h2 class="font-sunday text-5xl lg:text-6xl mb-4 leading-tight">{{ $t('details.whenHeading') }}</h2>
      <p>Saturday April 18th, 2026</p>
    </div>
  </main>
  <div class="bg-rose text-scarlet">
    <div class="max-w-7xl m-auto p-4">
      <h2 class="font-sunday text-5xl lg:text-6xl mb-4 leading-tight">FAQ</h2>
    </div>
  </div>
  <div class="bg-scarlet text-rose">
    <div class="max-w-7xl m-auto p-4 lg:flex gap-8">
      <div class="flex-1">
        <h2 class="font-sunday text-5xl lg:text-6xl mb-4 leading-tight">{{ $t('rsvp.heading') }}</h2>
      </div>
      <form class="flex-1">
        <div class="flex gap-4">
          <label for="first_name" class="w-full">
            First Name
            <InputElement v-model="firstName" type="text" />
          </label>
          <label for="last_name" class="w-full">
            Last Name
            <InputElement v-model="lastName" type="text" />
          </label>
        </div>
        <fieldset class="text-center">
          <legend class="text-lg font-bold">Will you be joining us?</legend>
          <label for="attending_yes">
            <input v-model="attending" type="radio" id="attending_yes" value="yes" name="attending"/>
            Yes
          </label>
          <label for="attending_no">
            <input v-model="attending" type="radio" id="attending_no" value="no" name="attending"/>
            No
          </label>
        </fieldset>
        <template v-if="attending === 'yes'">
          <fieldset>
            <legend>Meal Selection</legend>
            <template
              v-for="meal in mealOptions"
              :key="meal.id">
              <label :for="meal.id" >
                <input v-model="mealSelection" type="radio" :id="meal.id" :value="meal.name"/>
                {{ meal.name }}
              </label>
            </template>
          </fieldset>
        </template>
        <button type="submit" class="px-6 py-4 bg-taupe w-full cursor-pointer">Submit</button>
      </form>
    </div>
  </div>
</template>
