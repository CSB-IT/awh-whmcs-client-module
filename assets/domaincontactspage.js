(function () {

    document.querySelectorAll('[name$="[Identifier Type]"]').forEach(input => {

        const formGroup = input.closest('.form-group');
        const disclaimer = document.getElementById('ngdrrhuDCFields').querySelector('.disclaimer').cloneNode(true);
        formGroup.parentElement.insertBefore(disclaimer, formGroup);

        
        const select = document.createElement('select');
        const template = document.getElementById('ngdrrhuDCFields').querySelector('select[name="domaincontactidentifiertype"]');

        select.innerHTML = template.innerHTML;
        select.name = input.name;
        select.className= input.className;
        select.value = input.value;
        if (input.hasAttribute('data-original-value')) {
            select.setAttribute('data-original-value', input.getAttribute('data-original-value'));
        }

        

        input.replaceWith(select);

        

        
    });

    document.querySelectorAll('[name$="[Identifier Expires At]"]').forEach(input => {
        const template = document.getElementById('ngdrrhuDCFields').querySelector('input[name="domaincontactidentifierexpirationdate"]');
        input.setAttribute('onblur', template.getAttribute('onblur'));
        input.setAttribute('onfocus', template.getAttribute('onfocus'));
        input.setAttribute('placeholder', template.getAttribute('placeholder'));

    });

    document.querySelectorAll('[name$="[Identifier]"]').forEach(input => {
        const template = document.getElementById('ngdrrhuDCFields').querySelector('input[name="domaincontactidentifiernumber"]');
        input.setAttribute('placeholder', template.getAttribute('placeholder'));

    });


})();