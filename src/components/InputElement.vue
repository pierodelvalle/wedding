<template>
  <component
    :is="isTextarea ? 'textarea' : 'input'"
    :type="isTextarea ? null : type"
    :value="modelValue"
    class="block w-full px-3 py-2 border-slate border-b-1 focus:outline focus:outline-raspberry text-black"
    :class="{ 'h-32 resize-none' : type === 'textarea' }"
    @input="$emit('update:modelValue', $event.target.value)"
  />
</template>

<script>
export default {
  props: {
    modelValue: String,
    type: String
  },
  computed: {
    isTextarea() {
      return this.type === 'textarea';
    }
  }
};
</script>
