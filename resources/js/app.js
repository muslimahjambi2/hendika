import './bootstrap';
import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap/dist/js/bootstrap.bundle.min.js';

import './register.js';


import tinymce from 'tinymce/tinymce';
import 'tinymce/icons/default';
import 'tinymce/themes/silver';
import 'tinymce/models/dom';
import 'tinymce/plugins/link';
import 'tinymce/plugins/lists';
import 'tinymce/plugins/image';
import 'tinymce/plugins/code';
import 'tinymce/plugins/preview';

tinymce.init({
  selector: 'textarea#content',
  plugins: 'link lists image code preview',
  toolbar: 'undo redo | bold italic | alignleft aligncenter alignright | bullist numlist | link image | code preview',
  height: 400
});

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();
