<?php
?>

<form class="reg-form" id="oweb-event-form_form" action=<?php echo '"' . OWEB_PHP_FORM_SUBMIT_HANDLER . '"' ?> method="POST">
    <!-- <div class="form__title">Optigem Web Event Anmeldung</div> -->
    <p class="form_desc">Bitte füllen Sie das folgende Anmeldeformular aus.</p>

    <fieldset class="form__field">
        <legend class="form__legend">Persönliche Daten</legend>
        <div class="form__flex_raw">
            <input type="text" maxlength="50" class="form__input" name="firstname" id="firstname" placeholder="Vorname" required>
            <input type="text" maxlength="50" class="form__input" name="lastname" id="lastname" placeholder="Nachname" required>
        </div>
        <div class="form__flex_raw">
            <input type="email" maxlength="255" class="form__input form__one_line" name="emailPrivate" id="emailPrivate" placeholder="E-Mail (Privat)" required>
        </div>
        <div class="form__flex_raw">
            <input type="text" maxlength="50" class="form__input form__one_line" name="phonePrivate" id="phonePrivate" placeholder="Telefonnummer (Privat)" required>
        </div>
        <div class="form__flex_raw">
            <input type="text" maxlength="50" class="form__input form__one_line" name="street" id="street" placeholder="Straße und Hausnummer" required>
        </div>
        <div class="form__flex_raw">
            <input type="text" maxlength="10" class="form__input" name="postalCode" id="postalCode" placeholder="Postleitzahl" required>
            <input type="text" maxlength="50" class="form__input" name="city" id="city" placeholder="Ort / Stadt" required>
            <input type="text" maxlength="50" class="form__input" name="country" id="country" placeholder="Land" required>
        </div>
    </fieldset>

    <fieldset class="form__field">
        <legend class="form__legend">Weiteres</legend>

        <div class="form__flex_column">
            <label for="custom_1" class="form__label">Gibt es Hinweise zu Ernährung oder Barrierefreiheit, die wir berücksichtigen sollen?</label>
            <textarea class="form__input form__one_line" maxlength="100" name="custom_1" id="custom_1"
            placeholder="Bitte hier eintragen (max. 100 Zeichen)"></textarea>
            <span class="form__error">A sample error message.</span>
        </div>

        <div class="form__flex_column">
            <label for="feedback" class="form__label">Wie sind Sie auf diese Veranstaltung aufmerksam geworden?</label>
            <textarea class="form__input form__one_line" maxlength="100" name="feedback" id="feedback"
            placeholder="Bitte hier eintragen. (max. 100 Zeichen)"></textarea>
            <span class="form__error">A sample error message.</span>
        </div>

        <div class="form__item_normal">
            <label for="fav_language" class="form__label">Ich stimme zu, dass meine Kontaktdaten zur Organisation dieser Veranstaltung an die zuständigen Personen weitergegeben werden:</label>
            <div class="form__item_radio">
                <input type="radio" class="form__radio" id="html" name="fav_language" value="HTML">
                <label for="html">Ja</label><br>
            </div>
            <div class="form__item_radio">
                <input type="radio" class="form__radio" id="css" name="fav_language" value="CSS">
                <label for="css">Nein</label><br>
            </div>
            <span class="form__error">A sample error message.</span>
        </div>

        <div class="form__flex_column">
            <label for="numusers" class="form__label">Preiskategorien:</label>
            <div class="form__flex_raw">
                <div class="form__item_radio">
                    <div class="form__item_radio">
                        <input type="radio" class="form__radio" id="html" name="fav_language" value="HTML">
                        <label for="html">Standardteilnahme (Beispiel)</label><br>
                    </div>
                    <div class="form__item_radio">
                        <span class="form__info">Beispieloption – bitte an Ihre Veranstaltung anpassen</span>
                    </div>
                </div>
                <div class="form__item_radio">
                    <label class="form__legend" for="css">Preis auf Anfrage</label><br>
                </div>
            </div>

            <div class="form__flex_raw">
                <div class="form__item_radio">
                    <div class="form__item_radio">
                        <input type="radio" class="form__radio" id="html" name="fav_language" value="HTML">
                        <label for="html">Ermäßigte Teilnahme (Beispiel)</label><br>
                    </div>
                    <div class="form__item_radio">
                        <span class="form__info">Beispieloption – bitte an Ihre Veranstaltung anpassen</span>
                    </div>
                </div>
                <div class="form__item_radio">
                    <label class="form__legend" for="css">Preis auf Anfrage</label><br>
                </div>
            </div>
        </div>
        <div class="form_container">
            <div class="form__item_radio">
                <input id="confirm" type="checkbox"/>
                <label for="confirm">Ich akzeptiere die Datenschutzrichtlinie</label>
            </div>
        </div>
    </fieldset>
    <div class="form__flex_raw">
        <button class="form__btn" type="submit">Einreichen</button>
    </div>
</form>

<?php
