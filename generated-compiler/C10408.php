<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10408 {
public static function f10408($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l4 = 0.0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
do {
$t0 = C11697::f11697(__f32($l2 * (255.0)));
$l2 = $t0;
$l2 = (($l2 != $l2)) ? (0.0) : $l2;
$l2 = __fmin(((($l2 > (0.0))) ? $l2 : (0.0)), (255.0));
$l4 = __fmin((__fmax($l2, (0.0))), (255.0));
$t1 = ((((int)(($l4 < (4294967296.0)))) & ((int)(($l4 >= (0.0))))) === 0);
if ($t1) { break 1; }
$l5 = __trunc_u32($l4);
break 2;
} while (false);
$l5 = 0;
} while (false);
$l6 = (int)(($l2 != $l2));
$t2 = C11697::f11697(__f32($l1 * (255.0)));
$l2 = $t2;
$l2 = (($l2 != $l2)) ? (0.0) : $l2;
$l2 = __fmin(((($l2 > (0.0))) ? $l2 : (0.0)), (255.0));
$l7 = (int)(($l2 != $l2));
do {
do {
$l2 = __fmin((__fmax($l2, (0.0))), (255.0));
$t3 = ((((int)(($l2 < (4294967296.0)))) & ((int)(($l2 >= (0.0))))) === 0);
if ($t3) { break 1; }
$l8 = __trunc_u32($l2);
break 2;
} while (false);
$l8 = 0;
} while (false);
$l5 = ($l6) ? 0 : $l5;
$l6 = ($l7) ? 0 : $l8;
$t4 = C11697::f11697(__f32($l0 * (255.0)));
$l2 = $t4;
$l2 = (($l2 != $l2)) ? (0.0) : $l2;
$l2 = __fmin(((($l2 > (0.0))) ? $l2 : (0.0)), (255.0));
$l7 = (int)(($l2 != $l2));
do {
do {
$l2 = __fmin((__fmax($l2, (0.0))), (255.0));
$t5 = ((((int)(($l2 < (4294967296.0)))) & ((int)(($l2 >= (0.0))))) === 0);
if ($t5) { break 1; }
$l8 = __trunc_u32($l2);
break 2;
} while (false);
$l8 = 0;
} while (false);
$t6 = C10409::f10409(($l7) ? 0 : $l8, $l6, $l5, $l3);
return $t6;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
