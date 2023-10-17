<template>
  <div class="logo">
    <a href="#">
      <img src="../../assets/image/logo.png" alt="logo">
    </a>
  </div>
</template>

<script>
export default {
  name: 'MyLogo',
}
</script>

<style lang="scss">
  .logo {
    max-width: 100px;
    height: auto;
  }

  .logo img {
    width: 100%;
    height: 100%;
  }
  
  @media screen and (max-width: 500px) {
    .logo {
      max-width: 90px;
    }
  }
  
  @media screen and (max-width: 425px) {
    .logo {
      display: none;
    }
  }
</style>