import ElementUI from 'element-ui';
import 'element-ui/lib/theme-chalk/index.css';
import locale from 'element-ui/lib/locale/lang/en'

Nova.booting((Vue, router, store) => {
  // Vue.component('full-width-field', require('./components/FullWidthField'))
  Vue.component(
    'index-select-category-attr-vals',
    require('./components/IndexField').default
  )
  Vue.component(
    'detail-select-category-attr-vals',
    require('./components/DetailField').default
  )
  Vue.component(
    'form-select-category-attr-vals',
    require('./components/FormField').default
  )
})
