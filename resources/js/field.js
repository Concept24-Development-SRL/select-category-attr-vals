import ElementUI from 'element-plus';
import 'element-plus/theme-chalk/index.css';
import 'element-plus/theme-chalk/dark/css-vars.css';
// import 'element-plus/theme-chalk/src/icon.scss';
import en from 'element-plus/es/locale/lang/en'

// import FullWidthField from './components/FullWidthField'
import IndexField from './components/IndexField'
import DetailField from './components/DetailField'
import FormField from './components/FormField'

Nova.booting((app, store) => {
    // app.component('full-width-field', FullWidthField)
    app.component('index-select-category-attr-vals', IndexField)
    app.component('detail-select-category-attr-vals', DetailField)
    app.component('form-select-category-attr-vals', FormField)
})
