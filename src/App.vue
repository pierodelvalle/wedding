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

  <main class="max-w-xl m-auto">
    <div>
      <p>Concordia Club</p>
      <p>429 Ottawa St S</p>  
      <p>Kitchener, Ontario</p>
    </div>
    <p>Saturday April 18th, 2026</p>
    <form class="p-5 bg-gray-100">
      <label for="first_name">
        First Name
        <InputElement v-model="firstName" type="text" />
      </label>
      <label for="last_name">
        Last Name
        <InputElement v-model="lastName" type="text" />
      </label>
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
      <button type="submit" class="px-6 py-4 bg-emerald-100 w-full cursor-pointer">Submit</button>
    </form>
  </main>
</template>
