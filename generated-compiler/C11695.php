<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11695 {
public static function f11695($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
do {
$t0 = (($l2 & 2147483648) !== 0);
if ($t0) { break 1; }
$l3 = unpack('e', pack('q', (__add64($l1, -4544132024016830464))))[1];
$s0 = (($l3 * $l0) + $l3) * (5.486124068793689E+303);
return $s0;
} while (false);
do {
$l2 = __add64($l1, 4602678819172646912);
$l3 = unpack('e', pack('q', $l2))[1];
$l4 = $l3 * $l0;
$l0 = $l4 + $l3;
$t1 = (((int)(((abs($l0)) < (1.0)))) === 0);
if ($t1) { break 1; }
$l5 = (($l0 < (0.0))) ? (-1.0) : (1.0);
$l6 = $l0 + $l5;
$l0 = ($l6 + (($l4 + ($l3 - $l0)) + ($l0 + ($l5 - $l6)))) - $l5;
$l0 = (($l0 == (0.0))) ? (unpack('e', pack('q', ($l2 & (PHP_INT_MIN))))[1]) : $l0;
} while (false);
return $l0 * (2.2250738585072014E-308);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
