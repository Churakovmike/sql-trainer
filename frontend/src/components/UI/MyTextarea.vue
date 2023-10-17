<template>
  <textarea class="textarea border"></textarea>
</template>

<script>
export default {
  name: 'MyTextarea'
}
</script>

<style lang="scss">
  .textarea {
    width: 100%;
    min-height: 250px;
    min-width: 250px;
    padding: 20px;
    font-size: 15px;
  }
  
  @media screen and (max-width: 500px) {
    .textarea {
      font-size: 14px;
    }
  }
</style>