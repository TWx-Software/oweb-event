/**
 * window.onload: We need to wait until DOM is fully loaded.
 *
 * A page may contain more than one registration form (e.g. the legacy
 * [oweb-form] and a [oweb-form-created] form). Every handler is therefore
 * bound per form and scoped to that form's elements instead of relying on
 * document-global element ids.
 */
window.onload = function () {
    var forms = document.querySelectorAll("form");

    [].forEach.call(forms, function (form) {
        init_form(form);
    });

    reveal_status_messages();
};

/**
 * Reveals any server rendered success or error message banner that has text.
 *
 * The messages are rendered server side (e.g. "Das Anmeldeformular wurde
 * erfolgreich eingereicht!") and are hidden until they carry content.
 */
function reveal_status_messages() {
    [].forEach.call(document.querySelectorAll(".success-msg, .error-msg"), function (el) {
        if (el.textContent.trim() !== "") {
            el.style.display = "block";
        }
    });
}

/**
 * Bind all event handlers for a single form.
 */
function init_form(form) {
    var wrapper = form.querySelector("#participant_wrapper");
    if (!wrapper) {
        return;
    }

    var fieldset = form.querySelector("#form__field");
    var btn_add_p = form.querySelector("#form__btn_add_p");
    var btn_add_g = form.querySelector("#form__btn_add_g");
    var btn_add_c = form.querySelector("#form__btn_add_c");
    var guardian_templete = find_guardian_templete(form);
    var atb_checkbox = form.querySelector("#atb-checkbox");
    var retreat_checkboxes = form.querySelectorAll(".oweb-retreat");
    var state = { participants: 1, custom: 1, clone_id: 0, retreats_checked: 0 };

    form.addEventListener("submit", function (event) {
        form_validation_check(event, form);
    });

    form.addEventListener("change", function (event) {
        var target = event.target;
        if (target && target.name && target.name.indexOf("isInvoiceRecipient") === 0) {
            invoice_recipient_change(form, target);
        }
    });

    invoice_recipient_change(form, null);

    [].forEach.call(retreat_checkboxes, function (retreat) {
        retreat.addEventListener("click", function (event) {
            retreat_checkboxes_check(event, state);
        });
    });

    if (atb_checkbox) {
        atb_checkbox.addEventListener("click", function () {
            atb_check(form);
        });
    }

    if (btn_add_g) {
        btn_add_g.addEventListener("click", function () {
            add_guardian.call(this, form, guardian_templete, state);
        });
    }

    if (btn_add_p) {
        btn_add_p.addEventListener("click", function () {
            add_person(form, wrapper, fieldset, guardian_templete, state);
        });
    }

    if (btn_add_c) {
        btn_add_c.addEventListener("click", function () {
            add_custom.call(this, state);
        });
    }

    restore_form_postback(form, state, btn_add_p, btn_add_g);
}

/**
 * Restore shortcode values after a server-side validation error.
 *
 * The JSON is emitted as an escaped data attribute by the renderer. Cloned
 * participant/guardian controls are rebuilt before values are assigned.
 */
function restore_form_postback(form, state, btn_add_p, btn_add_g) {
    let rawPostback = form.dataset.owebPostback;
    if (!rawPostback) {
        return;
    }

    let values;
    try {
        values = JSON.parse(rawPostback);
    } catch (e) {
        console.warn("OWEB: Could not restore submitted form values.", e);
        delete form.dataset.owebPostback;
        return;
    }
    delete form.dataset.owebPostback;

    if (!values || typeof values !== "object") {
        return;
    }

    let cloneGroups = {};
    Object.keys(values).forEach(function (name) {
        let match = name.match(/__clone_(\d+)$/);
        if (!match) {
            return;
        }

        let cloneId = match[1];
        let baseName = name.slice(0, match.index);
        cloneGroups[cloneId] = cloneGroups[cloneId] || { participant: false, guardian: false };
        if ("firstname" === baseName) {
            cloneGroups[cloneId].participant = true;
        } else if ("g_firstname" === baseName) {
            cloneGroups[cloneId].guardian = true;
        }
    });

    Object.keys(cloneGroups).sort(function (a, b) {
        return Number(a) - Number(b);
    }).forEach(function (cloneId) {
        let group = cloneGroups[cloneId];
        state.clone_id = Number(cloneId);

        if (group.participant && btn_add_p) {
            btn_add_p.click();
        } else if (group.guardian && btn_add_g) {
            btn_add_g.click();
        }
    });

    Object.keys(values).forEach(function (name) {
        let field = form.elements.namedItem(name);
        if (!field) {
            return;
        }

        let fieldValues = Array.isArray(values[name]) ? values[name].map(String) : [String(values[name] == null ? "" : values[name])];
        let fields = field instanceof RadioNodeList ? Array.prototype.slice.call(field) : [field];

        fields.forEach(function (input) {
            if (input.type === "checkbox" || input.type === "radio") {
                input.checked = fieldValues.indexOf(input.value) !== -1 || (input.type === "checkbox" && fieldValues.indexOf("on") !== -1);
            } else if (input.tagName === "SELECT" && input.multiple) {
                Array.prototype.forEach.call(input.options, function (option) {
                    option.selected = fieldValues.indexOf(option.value) !== -1;
                });
            } else if ("value" in input) {
                input.value = fieldValues[0];
            }
        });
    });

    form.querySelectorAll("input[id^='s-atb-input']").forEach(function (hiddenInput) {
        if (!hiddenInput.value) {
            return;
        }

        let checkboxId = hiddenInput.id.replace("s-atb-input", "atb-checkbox");
        let checkbox = form.querySelector("#" + checkboxId);
        if (checkbox) {
            checkbox.checked = true;
        }

        let textId = hiddenInput.id.replace("s-atb-input", "atb-text");
        let atbText = form.querySelector("#" + textId);
        if (atbText) {
            atbText.removeAttribute("hidden");
        }
    });
}

/**
 * Find the guardian template element that belongs to a form. Each form
 * renders its own hidden template directly after </form>.
 */
function find_guardian_templete(form) {
    var el = form.nextElementSibling;

    while (el) {
        if (el.id === "form__guardian_templete") {
            return el;
        }
        el = el.nextElementSibling;
    }

    return null;
}

/**
 * Displays a form error in the shared error container and scrolls it into view.
 *
 * @param {string} message
 */
function show_form_error(message) {
    let errorEl = document.querySelector(".error-msg");

    if (!errorEl) {
        console.warn("OWEB: .error-msg element not found.");
        return;
    }

    errorEl.textContent = message;
    errorEl.style.display = "block";
    errorEl.scrollIntoView();
}

function form_validation_check(event, form) {
    /* Get the name elements of the first person and
     * the guardian/billing. We need to compare them.
     *
     * The guardian element should be empty when the first person AND
     * guardian/billing are the same.
     *
     * We need to fix it here in JS for we are using the guardian field
     * as the billing adress field due to lack of the OPTIGEM.Web Event
     * Rest API to offer a specific field for this purpose.
     *
     */
    let fname = form.querySelector("#firstname");
    let lname = form.querySelector("#lastname");
    let g_fname = form.querySelector("#g_firstname");
    let g_lname = form.querySelector("#g_lastname");

    if (fname && lname && g_fname && g_lname) {
        if (fname.value.toLowerCase() === g_fname.value.toLowerCase()
            && lname.value.toLowerCase() === g_lname.value.toLowerCase()) {
            console.log("err: first person and guardian are the same person!");
            g_fname.value = "";
            g_lname.value = "";
        }
    }

    let atbCheckboxes = form.querySelectorAll("[id^='atb-checkbox']");
    let hasUnchecked = false;
    let firstUncheckedContainer = null;

    atbCheckboxes.forEach(cb => {
        let containerId = cb.id.replace('atb-checkbox', 'atb_container');
        let errorId = cb.id.replace('atb-checkbox', 'agree_chk_error');
        let errorEl = form.querySelector("#" + errorId);

        if (!cb.checked) {
            hasUnchecked = true;
            if (errorEl) errorEl.style.display = 'block';
            if (!firstUncheckedContainer) {
                firstUncheckedContainer = form.querySelector("#" + containerId);
            }
        } else {
            if (errorEl) errorEl.style.display = 'none';
        }
    });

    if (hasUnchecked) {
        if (firstUncheckedContainer) firstUncheckedContainer.scrollIntoView();
        event.preventDefault();
        return;
    }

    let recaptchaEnabled = form.dataset.recaptchaEnabled === "1";
    if (!recaptchaEnabled) {
        return;
    }

    let tokenInput = form.querySelector("input[name='oweb_recaptcha_token']");
    let siteKey = form.dataset.recaptchaSiteKey;
    let action = form.dataset.recaptchaAction;
    let loadError = form.dataset.recaptchaLoadError;
    let verifyError = form.dataset.recaptchaVerifyError;

    event.preventDefault();

    if (form.dataset.recaptchaPending === "1") {
        return;
    }

    if (!tokenInput) {
        console.warn("OWEB: reCAPTCHA token input missing.");
        show_form_error(loadError);
        return;
    }

    if (!siteKey) {
        console.warn("OWEB: reCAPTCHA site key missing.");
        show_form_error(loadError);
        return;
    }

    if (typeof grecaptcha === "undefined") {
        console.warn("OWEB: grecaptcha library unavailable.");
        show_form_error(loadError);
        return;
    }

    form.dataset.recaptchaPending = "1";
    let settled = false;
    const timeoutId = window.setTimeout(function () {
        if (settled) {
            return;
        }

        settled = true;
        form.dataset.recaptchaPending = "0";
        console.warn("OWEB: reCAPTCHA token request timed out.");
        show_form_error(verifyError);
    }, 10000);

    function finish_with_error(message) {
        if (settled) {
            return;
        }

        settled = true;
        window.clearTimeout(timeoutId);
        form.dataset.recaptchaPending = "0";
        show_form_error(message);
    }

    try {
        grecaptcha.ready(function () {
            if (settled) {
                return;
            }

            try {
                let result = grecaptcha.execute(siteKey, { action: action });
                if (!result || typeof result.then !== "function") {
                    finish_with_error(verifyError);
                    return;
                }

                result.then(function (token) {
                    if (settled) {
                        return;
                    }
                    if (typeof token !== "string" || token === "") {
                        finish_with_error(verifyError);
                        return;
                    }

                    settled = true;
                    window.clearTimeout(timeoutId);
                    tokenInput.value = token;
                    form.dataset.recaptchaPending = "0";
                    form.submit();
                }).catch(function (e) {
                    console.warn("OWEB: reCAPTCHA token request failed:", e);
                    if (e && e.message && e.message.indexOf("Invalid site key") !== -1) {
                        finish_with_error("reCAPTCHA-Site-Key ist ungültig. Bitte kontaktieren Sie den Seitenbetreiber.");
                    } else {
                        finish_with_error(verifyError);
                    }
                });
            } catch (e) {
                console.warn("OWEB: reCAPTCHA execute error:", e);
                if (e && e.message && e.message.indexOf("Invalid site key") !== -1) {
                    finish_with_error("reCAPTCHA-Site-Key ist ungültig. Bitte kontaktieren Sie den Seitenbetreiber.");
                } else {
                    finish_with_error(verifyError);
                }
            }
        });
    } catch (e) {
        console.warn("OWEB: reCAPTCHA initialization error:", e);
        finish_with_error(verifyError);
    }
}

function retreat_checkboxes_check(evt, state) {
    if (evt.currentTarget.checked == true) {
        state.retreats_checked++;
        if (state.retreats_checked > 2) {
            evt.currentTarget.checked = false;
            state.retreats_checked--;
        }
    } else {
        state.retreats_checked--;
    }
    console.log("Retreats: " + evt.currentTarget.checked + ", " + state.retreats_checked);
}

/**
 * Handles the "participant is the invoice recipient" checkboxes.
 *
 * OPTIGEM allows the flag on at most one participant and forbids a separate
 * invoiceRecipient object at the same time. Therefore checking one box
 * unchecks the others (radio-like) and hides+disables the billing block so
 * its fields are not submitted. When no participant is flagged, the billing
 * block is shown again.
 */
function invoice_recipient_change(form, target) {
    let checkboxes = form.querySelectorAll("[name^='isInvoiceRecipient']");
    let anyChecked = false;

    /*
     * Radio-like behavior: the moment a box is checked, all the others are
     * unchecked so only one participant can be the invoice recipient.
     */
    if (target && target.checked) {
        checkboxes.forEach(function (cb) {
            if (cb !== target) {
                cb.checked = false;
            }
        });
    }

    checkboxes.forEach(function (cb) {
        if (cb.checked) {
            anyChecked = true;
        }
    });

    let billing = form.querySelector("[data-oweb-billing-block]");
    if (!billing) {
        return;
    }

    if (anyChecked) {
        billing.style.display = "none";
        billing.querySelectorAll("input, select, textarea").forEach(function (el) {
            el.disabled = true;
        });
    } else {
        billing.style.display = "";
        billing.querySelectorAll("input, select, textarea").forEach(function (el) {
            el.disabled = false;
        });
    }
}

function atb_check(form) {
    let atb_checkbox = form.querySelector("#atb-checkbox");

    if (!atb_checkbox) {
        return;
    }

    if (atb_checkbox.checked == true) {
        console.log("ATB checked.");
        var s_atb_input = form.querySelector("#s-atb-input");
        var atb_checkbox1 = form.querySelector("#atb-checkbox1");
        var atb_text = form.querySelector("#atb-text");
        var agree_chk_error = form.querySelector("#agree_chk_error");

        if (s_atb_input) s_atb_input.value = "ATB akzeptiert";
        if (atb_checkbox1) atb_checkbox1.required = true;
        if (atb_text) atb_text.removeAttribute("hidden");
        if (agree_chk_error) agree_chk_error.style.display = 'none';
    } else {
        console.log("ATB NOT checked.");
        var atb_text = form.querySelector("#atb-text");
        var atb_checkbox1 = form.querySelector("#atb-checkbox1");

        if (atb_text) atb_text.setAttribute("hidden", "");
        if (atb_checkbox1) atb_checkbox1.required = false;
    }
}

function add_custom(state) {
    if (state.custom > 14) {
        console.log("Max. count of custom fields reached!");
        return;
    }

    /**
     * Get the parent element of this button element.
     */
    let parent = this.parentElement;
    let custom_inputs_el = parent.querySelectorAll(".form__custom_inputs");

    /**
     * Create new 'close' element and insert it at the beginning of the participant clone element.
     * Add the event listener function to it that removes the currect clone element when it is clicked.
     * <input type="text" maxlength="50" class="form__input" name="pricecategory" id="pricecategory" placeholder="Preiskategorie" required>
     */
    let custom_el = document.createElement("input");
    custom_el.className = "form__input form__one_line";
    custom_el.name = "custom" + state.custom;
    custom_el.id = "custom" + state.custom;
    custom_el.placeholder = "<custom" + state.custom + ">";
    custom_el.maxLength = 50;
    custom_el.type = "text";

    /**
     * Append the cloned participant to the fieldset wrapper element
     */
    if (custom_inputs_el[0]) {
        custom_inputs_el[0].appendChild(custom_el);
    }
    state.custom++;

    console.log("Number of custom field: " + state.custom);
}

function add_guardian(form, guardian_templete, state) {
    /**
     * Get the parent element of this button element.
     */
    let parent = this.parentElement;

    let guardian_el = parent.querySelector(".form__guardian_wrapper");
    if (guardian_el) {

        console.log("remove guardian element");
        guardian_el.remove();
        this.innerHTML = "Betreuer hinzufügen";

    } else {

        console.log("adding guardian form");

        if (!guardian_templete) {
            console.warn("OWEB: guardian template not found.");
            return;
        }

        /**
         * Clone from guradian templete div-Element and append it to end of the current element "form__field"
         */
        let clone_guardian_el = guardian_templete
            .cloneNode("deep");
        clone_guardian_el.className = "form__guardian_wrapper";
        clone_guardian_el.id = 'form__guardian_clone' + state.clone_id;

        let all_inputs = clone_guardian_el.querySelectorAll(".form__input");
        all_inputs.forEach((item) => {
            item.name += '__clone_' + state.clone_id;
            item.id += '__clone_' + state.clone_id;
            console.log("guardian.name (id) is now: " + item.name + ", " + item.id);
        });

        state.clone_id++;

        parent.appendChild(clone_guardian_el);

        this.innerHTML = "Betreuer entfernen";

    }
}

function add_person(form, wrapper, fieldset, guardian_templete, state) {
    const fs_form_clone_el = fieldset.cloneNode("deep");

    // Use clone_id consistently for all IDs in the clone object
    let current_clone_id = state.clone_id;
    state.clone_id++;

    fs_form_clone_el.id += '__clone_' + current_clone_id;

    let all_inputs = fs_form_clone_el.querySelectorAll(".form__input, [name^='isInvoiceRecipient']");
    all_inputs.forEach((item) => {
        item.name += '__clone_' + current_clone_id;
        item.id += '__clone_' + current_clone_id;
        console.log("item.name (id) is now: " + item.name + ", " + item.id);
    });

    // Modify IDs of checkbox elements in the clone
    let clonedAtbCheckbox = fs_form_clone_el.querySelector("#atb-checkbox");
    let clonedAtbContainer = fs_form_clone_el.querySelector("#atb_container");
    let clonedAgreeChkError = fs_form_clone_el.querySelector("#agree_chk_error");
    let clonedAtbText = fs_form_clone_el.querySelector("#atb-text");
    let clonedSAtbInput = fs_form_clone_el.querySelector("#s-atb-input");

    if (clonedAtbCheckbox) clonedAtbCheckbox.id += '__clone_' + current_clone_id;
    if (clonedAtbContainer) clonedAtbContainer.id += '__clone_' + current_clone_id;
    if (clonedAgreeChkError) clonedAgreeChkError.id += '__clone_' + current_clone_id;
    if (clonedAtbText) clonedAtbText.id += '__clone_' + current_clone_id;

    if (clonedSAtbInput) {
        clonedSAtbInput.id += '__clone_' + current_clone_id;
        clonedSAtbInput.name += '__clone_' + current_clone_id;
    }

    // Update the 'for' attribute of the label to match the new checkbox ID
    let clonedLabel = fs_form_clone_el.querySelector("label[for='atb-checkbox']");
    if (clonedLabel) {
        clonedLabel.setAttribute("for", "atb-checkbox__clone_" + current_clone_id);
    }

    // Update the 'for' attribute of the invoice-recipient checkbox label
    let irCheckboxLabel = fs_form_clone_el.querySelector("label[for='isInvoiceRecipient']");
    if (irCheckboxLabel) {
        irCheckboxLabel.setAttribute("for", "isInvoiceRecipient__clone_" + current_clone_id);
    }

    // Add event listener for the cloned checkbox
    if (clonedAtbCheckbox) {
        clonedAtbCheckbox.addEventListener("click", function () {
            if (this.checked == true) {
                console.log("ATB checked for clone " + current_clone_id);
                if (clonedSAtbInput) clonedSAtbInput.value = "ATB akzeptiert";
                if (clonedAtbText) clonedAtbText.removeAttribute("hidden");
                if (clonedAgreeChkError) clonedAgreeChkError.style.display = 'none';
            } else {
                console.log("ATB NOT checked for clone " + current_clone_id);
                if (clonedAtbText) clonedAtbText.setAttribute("hidden", "");
            }
        });
    }

    /**
     * Get the guardian button element from the new form__field-Clone element
     * and add the event listener to it.
     */
    let btn_add_g_clone = fs_form_clone_el.querySelector("#form__btn_add_g");
    if (btn_add_g_clone) {
        btn_add_g_clone.addEventListener("click", function () {
            add_guardian.call(this, form, guardian_templete, state);
        });

        /**
         * If a guardian element exists then remove it for now.
         */
        let guardian_el = fs_form_clone_el.querySelector(".form__guardian_wrapper");
        if (guardian_el) {

            console.log("remove guardian element");
            guardian_el.remove();
            btn_add_g_clone.innerHTML = "Betreuer einfügen";

        }
    }

    /**
     * Create new 'close' element and insert it at the beginning of the participant clone element.
     * Add the event listener function to it that removes the currect clone element when it is clicked.
     */
    let close_el = document.createElement("div");
    close_el.className = "close_wrapper";
    let html =
        '<div class="close"><span class="material-icons-outlined">close</span></div>';
    close_el.insertAdjacentHTML("beforeend", html);
    fs_form_clone_el.prepend(close_el);
    close_el.addEventListener("click", function () {
        fs_form_clone_el.remove();
        state.participants--;
    });

    /**
     * Append the cloned participant to the fieldset wrapper element
     */
    wrapper.appendChild(fs_form_clone_el);
    state.participants++;

    console.log("Number of participants: " + state.participants);
}
