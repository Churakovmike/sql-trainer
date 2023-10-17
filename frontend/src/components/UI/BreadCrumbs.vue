<template>
  <div class="bread-crumbs">
    <slot></slot>
  </div>
</template>

<script>
export default {
  name: 'BreadCrumbs',
}
</script>

<style lang="scss">
  .bread-crumbs {
    align-self: flex-start;
    line-height: 150%;
    color: #808080;
  }

  @media screen and (max-width: 500px) {
    .bread-crumbs {
      font-size: 15px;
    }
  }

  @media screen and (max-width: 375px) {
    .bread-crumbs {
      font-size: 14px;
    }
  }
</style>