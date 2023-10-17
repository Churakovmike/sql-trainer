<template>
  <ul class="nav">
    <NavItem
      v-for="item in items"
      :key="item.name"
      :route="item.route"
      :isMenuOpen="isMenuOpen"
    >
      {{ item.name }}
    </NavItem>
  </ul>
</template>

<script>

export default {
  name: 'NavSection',
  props: {
    items: {
      type: Array,
    },
    isMenuOpen: {
      type: Boolean,
      default: false,
    }
  },
}
</script>

<style lang="scss">
</style>