<template>
  <div class="fixed top-1 right-1 z-50 px-4 py-2 bg-cream border border-pink shadow">
    {{ $t("main.switchLang") }}: 
    <select id="lang-select" name="lang-select" class="p-1" v-model="$i18n.locale">
      <option v-for="(lang, i) in langs" :key="`Lang${i}`" :value="lang.value">
        <template v-if="lang.value === 'es'">
          🇪🇸
        </template>
        <template v-else>
          🇺🇸
        </template>
        {{ lang.label }}
      </option>
    </select>
  </div>
</template>
<script>
export default {
  data() {
    return {
      langs: [
        {
          label: "Español",
          value: "es",
        },
        {
          label: "English",
          value: "en",
        },
      ],
    };
  },
};
</script>