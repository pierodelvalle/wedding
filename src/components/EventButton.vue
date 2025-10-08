<template>
  <component
    :is="isLink ? 'a' : 'button'"
    :href="isLink ? href : undefined"
    class="inline-block mt-4 rounded bg-raspberry text-white hover:bg-scarlet transition-all cursor-pointer py-2 px-5">
    <slot />
  </component>
</template>

<script>
export default {
  props: {
    href: String
  },
  computed: {
    isLink() {
      return !!this.href
    }
  }
}
</script>
