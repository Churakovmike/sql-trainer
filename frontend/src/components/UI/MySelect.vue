<template>
  <select
    class="select border"
    :value="modelValue"
    @change="changeOptions"
  >
    <option class="select__title" value="" disabled>{{ title }}</option>
    <option
      class="select__item"
      v-for="option in options"
      :key="option.name"
      :value="option.value"
    >
      {{ option.name }}
    </option>
  </select>
</template>

<script>
export default {
  name: 'MySelect',
  props: {
    title: {
      type: String,
    },
    modelValue:{
      type: String,
      default: () => {},
    },
    options: {
      type: Array,
    }
  },
  methods: {
    changeOptions(event) {
      this.$emit('update:modelValue', event.target.value)
    }
  }
}
</script>

<style lang="scss">
  .select {
    padding: 5px;
    transition: all 0.3s ease;

    &__item {
      padding: 5px;
    }
  }

  @media screen and (max-width: 500px) {
    .select {
      font-size: 15px;
    }
  }

  @media screen and (max-width: 375px) {
    .select {
      font-size: 14px;
    }
  }
</style>