<template>
  <div id="app">
    <loading ref="loading" />
    <component :is="this.$route.meta.layout || 'div'">
      <router-view />
    </component>
  </div>
</template>

<script>
import Loading from './Loading';
import {userDetail} from "../helpers/axios";
export default {
  el: '#app',
  components: {
    Loading
  },
  mounted () {
    this.$loading = this.$refs.loading;
  },
  /*beforeCreate() {
    userDetail( (response) => {
      this.user = response.data
      let payload = {user:response.data[0],isLoggedIn:true};
      this.$store.commit('setAuthUser', payload);
      localStorage.setItem('authUser', JSON.stringify(payload));
    },(error) => {
      console.log('Auth',error);
    });
  },*/

}
</script>
