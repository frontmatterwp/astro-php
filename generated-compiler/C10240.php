<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10240 {
public static function f10240($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
C8905::f8905($l1, $l0);
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = C11697::f11697(unpack('g', $__astroCompiler_M, $t0)[1]);
$l5 = $t1;
$l5 = (($l5 != $l5)) ? (0.0) : $l5;
$l5 = __fmin(((($l5 > (0.0))) ? $l5 : (0.0)), (255.0));
$l6 = __fmin((__fmax($l5, (0.0))), (255.0));
$t2 = ((((int)(($l6 < (4294967296.0)))) & ((int)(($l6 >= (0.0))))) === 0);
if ($t2) { break 1; }
$l0 = __trunc_u32($l6);
break 2;
} while (false);
$l0 = 0;
} while (false);
$l2 = (int)(($l5 != $l5));
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = C11697::f11697(unpack('g', $__astroCompiler_M, $t3)[1]);
$l5 = $t4;
$l5 = (($l5 != $l5)) ? (0.0) : $l5;
$l5 = __fmin(((($l5 > (0.0))) ? $l5 : (0.0)), (255.0));
$l3 = (int)(($l5 != $l5));
do {
do {
$l5 = __fmin((__fmax($l5, (0.0))), (255.0));
$t5 = ((((int)(($l5 < (4294967296.0)))) & ((int)(($l5 >= (0.0))))) === 0);
if ($t5) { break 1; }
$l4 = __trunc_u32($l5);
break 2;
} while (false);
$l4 = 0;
} while (false);
$l0 = ($l2) ? 0 : $l0;
$l2 = ($l3) ? 0 : $l4;
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = C11697::f11697(unpack('g', $__astroCompiler_M, $t6)[1]);
$l5 = $t7;
$l5 = (($l5 != $l5)) ? (0.0) : $l5;
$l5 = __fmin(((($l5 > (0.0))) ? $l5 : (0.0)), (255.0));
$l3 = (int)(($l5 != $l5));
do {
do {
$l5 = __fmin((__fmax($l5, (0.0))), (255.0));
$t8 = ((((int)(($l5 < (4294967296.0)))) & ((int)(($l5 >= (0.0))))) === 0);
if ($t8) { break 1; }
$l4 = __trunc_u32($l5);
break 2;
} while (false);
$l4 = 0;
} while (false);
$t9 = $l1 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = C10409::f10409(($l3) ? 0 : $l4, $l2, $l0, unpack('g', $__astroCompiler_M, $t9)[1]);
$l0 = $t10;
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
