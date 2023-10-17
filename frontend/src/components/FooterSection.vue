<template>
  <footer class="footer">
    <div class="footer__content">
      <div class="footer__text">
        text text text text text
        text text text text text
        text text text text text
        text text text
      </div>
      <MyLogo/>
      <div class="footer__text">
        text text text text text
        text text text text text
        text text text text text
        text text text
      </div>
    </div>
    <div class="footer__line">
      <p>
        text text text text text
        text text text text text
        text text text text text
        text text text text text
      </p>
    </div>
  </footer>
</template>

<script>

export default {
  name: 'FooterSection',
}
</script>

<style lang="scss">
  .footer {
    display: flex;
    flex-direction: column;
    gap: 20px;
    padding: 15px 30px;
    background-color: rgba(128, 128, 128, 0.3);

    &__content {
      display: flex;
      gap: 10px;
      flex-shrink: 0;
      justify-content: space-evenly;
      align-items: center;
    }

    &__text {
      max-width: 300px;
      text-align: center;
    }
    
    &__line {
      border-top: 1px solid #808080;
      padding-top: 20px;
      text-align: center;
    }
  }
  
  @media screen and (max-width: 640px) {
    .footer {
      padding: 15px 25px;
    }
  }

  @media screen and (max-width: 500px) {
    .footer {
      padding: 10px 20px;

      &__text {
        font-size: 15px;
      }
    }
  }

  @media screen and (max-width: 425px) {
    .footer {
      padding: 10px 15px;
    }
  }

  @media screen and (max-width: 375px) {
    .footer {
      gap: 8px;
      padding: 10px 10px;

      &__text {
        font-size: 14px;
      }
    }
  }
</style>