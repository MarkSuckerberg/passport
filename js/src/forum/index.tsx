import { extend, override } from 'flarum/common/extend';
import app from 'flarum/forum/app';
import LogInButtons from 'flarum/forum/components/LogInButtons';
import LogInButton from 'flarum/forum/components/LogInButton';
import HeaderSecondary from 'flarum/forum/components/HeaderSecondary';
import SettingsPage from "flarum/forum/components/SettingsPage";
import ItemList from 'flarum/common/utils/ItemList';

app.initializers.add('fof-passport', (app) => {
  extend(LogInButtons.prototype, 'items', function (items: ItemList<LogInButton>) {
    items.add(
      'fof-passport',
      LogInButton.component(
        {
          className: 'Button LogInButton--passport',
          icon: app.forum.attribute('fof-passport.loginIcon'),
          path: '/auth/passport',
        },
        app.forum.attribute('fof-passport.loginTitle')
      )
    );
  });

  // LogInModal, SignUpModal and SettingsPage are lazy loaded in 2.x, so they are extended by module path.
  extend('flarum/forum/components/LogInModal', 'fields', function (this: any, items: ItemList<Mithril.Children>) {
    ['identification', 'password', 'remember', 'submit'].forEach((key) => items.remove(key));
  });

  // Hide sign up form
  extend('flarum/forum/components/SignUpModal', "fields", function (items) {
    // Add welcome message
    if (this.attrs.token && app.forum.attribute("signUpWelcomeText")) {
      items.add(
        "welcome-message",
        <p className={"SignUpWelcomeText"}>
          {app.forum.attribute("signUpWelcomeText")}
        </p>,
        99
      );
    }

    // Registration token
    if (!this.attrs.token) {
      items.remove("username");
      items.remove("email");
      items.remove("submit");
    }

    items.remove("password");
  });

  // Replace login footer
  override('flarum/forum/components/LogInModal', "footer", function () {
    if (app.forum.attribute("forgotPasswordLink") === "") return null;

    return (
      <p className="LogInModal-forgotPassword">
        <a href={app.forum.attribute("forgotPasswordLink")} target={"_blank"}>
          {app.translator.trans("core.forum.log_in.forgot_password_link")}
        </a>
      </p>
    );
  });

  // Replace sign up button
  extend('flarum/forum/components/HeaderSecondary', "items", function (items) {
    if (app.forum.attribute("replaceLoginWithFoFPassport") == false) return;

    // Replace sign up button
    if (app.forum.attribute("allowSignUp")) {
      items.replace(
        "signUp",
        LogInButton.component(
          {
            className: "Button Button--link",
            icon: app.forum.attribute('fof-passport.loginIcon'),
            path: "/auth/passport",
          },
          app.translator.trans("core.forum.header.sign_up_link")
        )
      );
    }

    items.replace(
      "logIn",
      LogInButton.component(
        {
          className: "Button Button--link",
          path: "/auth/passport",
        },
        app.translator.trans("core.forum.header.log_in_link")
      )
    );
  });

  // Remove 'Password' button
  extend('flarum/forum/components/SettingsPage', "accountItems", function (items) {
    // Replace button
    if (app.forum.attribute("changePasswordLink")) {
      items.replace(
        "changePassword",
        <a
          href={app.forum.attribute("changePasswordLink")}
          target={"_blank"}
          className="Button"
        >
          {app.translator.trans("core.forum.settings.change_password_button")}
        </a>
      );
    } else {
      items.remove("changePassword");
    }

    // Remove change mail button
    if (app.forum.attribute("allowChangeMail") == false) {
      items.remove("changeEmail");
    }
  });
});
