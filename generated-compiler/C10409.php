<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10409 {
public static function f10409($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l4 = 0;
$l5 = 0;
$t0 = C11697::f11697(__f32($l3 * (255.0)));
$l3 = $t0;
$l3 = (($l3 != $l3)) ? (0.0) : $l3;
$l3 = __fmin(((($l3 > (0.0))) ? $l3 : (0.0)), (255.0));
$l4 = (int)(($l3 != $l3));
do {
do {
$l3 = __fmin((__fmax($l3, (0.0))), (255.0));
$t1 = ((((int)(($l3 < (4294967296.0)))) & ((int)(($l3 >= (0.0))))) === 0);
if ($t1) { break 1; }
$l5 = __trunc_u32($l3);
break 2;
} while (false);
$l5 = 0;
} while (false);
return (((((($l4) ? 0 : $l5) << (24 & 31)) & 0xFFFFFFFF) | ((($l2 & 255) << (16 & 31)) & 0xFFFFFFFF)) | ((($l1 & 255) << (8 & 31)) & 0xFFFFFFFF)) | ($l0 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
