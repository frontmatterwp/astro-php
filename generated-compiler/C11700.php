<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11700 {
public static function f11700($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l2 = 0.0;
$l3 = 0.0;
$l4 = 0.0;
$l2 = $l0 * $l0;
$l3 = $l0 * $l2;
$l4 = $l2 * $l2;
$l2 = (($l3 * $l4) * (($l4 * (($l2 * (0.009465647849436732)) + (0.002974357433599673))) + (($l2 * (0.024528318116654728)) + (0.05338123784456704)))) + (($l3 * (($l2 * (0.13339200271297674)) + (0.3333313950307914))) + $l0);
return __f32((($l1) ? (__fdiv((-1.0), $l2)) : $l2));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
