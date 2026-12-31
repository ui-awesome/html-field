# AI assistance

The [`ui-awesome-html-field` skill](../skills/ui-awesome-html-field/SKILL.md) helps you render a form field from typed
data, choose its control, theme its parts, and check the label, the hint and the errors. The application supplies the
data, from `ui-awesome/model` or from its own form model. The skill does not require a Yii application.

## Install in an application

### Composer installation

Run the following from the application root when its lockfile already includes `ui-awesome/html-field`.

```bash
composer install
```

Check whether the installed revision includes `skills/ui-awesome-html-field/SKILL.md`. Installing the PHP library alone
does not register a client skill. For synchronization, follow the
[Composer setup guide](https://github.com/yii2-framework/docs/blob/main/src/content/docs/project/ai-agents.md#composer-installation)
for `llm/skills` 1.15.0 in the application. Choose one source for this skill.

- **Installed package.** If the installed package ships the bundle, explicitly trust `ui-awesome/html-field` in
  `dependencies.composer.trusted` in `skills.json`. Look for `extra.skills.source` set to `skills` in the package
  manifest. A revision without that declaration needs plugin discovery enabled or an explicit source.
- **Local checkout.** For an unpublished bundle, review the directory and register it by absolute path. This command
  trusts that source. The application's lockfile does not pin its contents.

  ```bash
  composer skills:add /absolute/path/to/html-field/skills --skill=ui-awesome-html-field
  ```

With `auto-sync` enabled, subsequent Composer installs and updates refresh the configured client directories. For manual
synchronization or after changing the local source, run `composer skills:update`. Check the donor, destination and
synchronization status with `composer skills:show`.

### Optional npx installation

As an alternative, use a reviewed checkout that contains the bundle. From the application root, list the available
skills first. Select only the clients you use.

```bash
npx skills@1.7.2 add /absolute/path/to/html-field --list
npx skills@1.7.2 add /absolute/path/to/html-field --skill ui-awesome-html-field --agent codex claude-code opencode
```

Keep the installation local to the project. Refresh copied bundles after an update and check that links still resolve.

## Verify discovery and activation

In this checkout, the two client paths below link to the same editable directory, `skills/ui-awesome-html-field/`. In a
consuming application, check that the complete bundle is available at the appropriate project path. If installing
manually, copy or link the whole directory, including `agents/openai.yaml`.

| Client      | Project path                           | Explicit activation                                |
| ----------- | -------------------------------------- | -------------------------------------------------- |
| Claude Code | `.claude/skills/ui-awesome-html-field` | `/ui-awesome-html-field`                           |
| Codex       | `.agents/skills/ui-awesome-html-field` | `$ui-awesome-html-field`                           |
| OpenCode    | `.agents/skills/ui-awesome-html-field` | Ask the skill tool to load `ui-awesome-html-field` |

Start a fresh session at the project root. Check that the client lists the project copy, then invoke the skill. Confirm
the client loaded the intended `SKILL.md` and run the generated PHP against the installed library. A listing alone only
confirms discovery.

## Example prompts

### Render an email field

```text
$ui-awesome-html-field
Render the email field of a Contact class with an Email value object. Include a hint and an error containing < and &.
Render twice and check that the label targets the input, that aria-describedby names the hint and the error once,
and that the error is encoded once.
```

### Theme a form

```text
Write a theme for the parts of ui-awesome/html-field with the classes of our design system.
Show a text field, a checkbox and a list of radio buttons, each one valid and invalid, without changing the calls.
```

### Feed a field from another form model

```text
Our forms are yii\base\Model classes. Render their fields with ui-awesome/html-field, without changing the models.
Verify that an unchecked box sends "0" and that every error has the identifier that its control names.
```

For an automatic selection check, try a field task without naming the skill. Compare it with an unrelated task, such as
explaining a database index. Record whether the client loaded the skill separately from the test result.

[Back to documentation](../README.md#documentation)
