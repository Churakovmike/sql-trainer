<template>
  <button class="button">
    <slot></slot>
  </button>
</template>

<script>
export default {
  name: 'MyButton',
}
</script>

<style lang="scss">
  .button {
    align-self: center;
    background-color: #4CAD59;
    border-radius: 20px 15px;
    color: #ffffff;
    max-width: 150px;
    padding: 10px;
    transition: all 0.3s ease;
  }

  .button:hover {
    background-color: #367A3F;
    transition: all 0.3s ease;
  }

  .button:active {
    transform: scale(1.05);
  }
  
  @media screen and (max-width: 500px) {
    .button {
      font-size: 15px;
    }
  }
  
  @media screen and (max-width: 375px) {
    .button {
      font-size: 14px;
    }
  }
</style>