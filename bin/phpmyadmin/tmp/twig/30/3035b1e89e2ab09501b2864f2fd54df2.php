<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;

/* table/operations/view.twig */
class __TwigTemplate_24f6885a8d7944bce5ec110a843b7f6a extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 1
        yield "<div class=\"container-fluid\">
  <form method=\"post\" action=\"";
        // line 2
        yield PhpMyAdmin\Url::getFromRoute("/view/operations");
        yield "\">
    ";
        // line 3
        yield PhpMyAdmin\Url::getHiddenInputs(($context["db"] ?? null), ($context["table"] ?? null));
        yield "
    <input type=\"hidden\" name=\"reload\" value=\"1\">
    <input type=\"hidden\" name=\"submitoptions\" value=\"1\">

    <div class=\"card mb-2\">
      <div class=\"card-header\">";
yield _gettext("Operations");
        // line 8
        yield "</div>
      <div class=\"card-body\">
        <div class=\"row row-cols-lg-auto g-3 align-items-center\">
          <div class=\"col-12\">
            <label for=\"newNameInput\">";
yield _gettext("Rename view to");
        // line 12
        yield "</label>
          </div>
          <div class=\"col-12\">
            <input id=\"newNameInput\" class=\"form-control\" type=\"text\" name=\"new_name\" onfocus=\"this.select()\" value=\"";
        // line 15
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["table"] ?? null), "html", null, true);
        yield "\" required>
          </div>
        </div>
      </div>
      <div class=\"card-footer text-end\">
        <input class=\"btn btn-primary\" type=\"submit\" value=\"";
yield _gettext("Go");
        // line 20
        yield "\">
      </div>
    </div>
  </form>

  <div class=\"card mb-2\">
    <div class=\"card-header\">";
yield _gettext("Delete data or table");
        // line 26
        yield "</div>
    <div class=\"card-body\">
      <div class=\"card-text\">
        ";
        // line 29
        yield PhpMyAdmin\Html\Generator::linkOrButton(PhpMyAdmin\Url::getFromRoute("/sql"), Twig\Extension\CoreExtension::merge(        // line 31
($context["url_params"] ?? null), ["sql_query" => ("DROP VIEW " . PhpMyAdmin\Util::backquote(        // line 32
($context["table"] ?? null))), "goto" => PhpMyAdmin\Url::getFromRoute("/table/structure"), "reload" => true, "purge" => true, "message_to_show" => $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::sprintf(_gettext("View %s has been dropped."),         // line 36
($context["table"] ?? null))), "table" =>         // line 37
($context["table"] ?? null)]), _gettext("Delete the view (DROP)"), ["id" => "drop_view_anchor", "class" => "text-danger ajax"]);
        // line 44
        yield "
        ";
        // line 45
        yield PhpMyAdmin\Html\MySQLDocumentation::show("DROP VIEW");
        yield "
      </div>
    </div>
  </div>
</div>
";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "table/operations/view.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable()
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo()
    {
        return array (  98 => 45,  95 => 44,  93 => 37,  92 => 36,  91 => 32,  90 => 31,  89 => 29,  84 => 26,  75 => 20,  66 => 15,  61 => 12,  54 => 8,  45 => 3,  41 => 2,  38 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "table/operations/view.twig", "C:\\Tnserver\\bin\\phpmyadmin\\templates\\table\\operations\\view.twig");
    }
}
