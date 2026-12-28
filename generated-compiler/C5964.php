<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5964 {
public static function f5964($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0;
$l6 = 0;
$l1 = 0;
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('e', $__astroCompiler_M, $t0)[1];
$l5 = unpack('q', pack('e', $l3))[1];
$l6 = $l5 & 9223372036854775807;
$t1 = ((((int)(__ltu64((__add64($l6, -1)), 4503599627370495))) | ((int)(__ltu64((__add64($l6, -4503599627370496)), 9214364837600034816)))) === 0);
if ($t1) { break 1; }
do {
$t2 = (((int)(($l3 <= (2147483647.0)))) === 0);
if ($t2) { break 1; }
$t3 = (((int)(($l3 >= (-2147483648.0)))) === 0);
if ($t3) { break 1; }
do {
do {
$l4 = __fmin((__fmax($l3, (-2147483648.0))), (2147483647.0));
$t4 = (((int)(((abs($l4)) < (2147483648.0)))) === 0);
if ($t4) { break 1; }
$l1 = __trunc_s32($l4);
break 2;
} while (false);
$l1 = 2147483648;
} while (false);
$l1 = (($l3 != $l3)) ? 0 : $l1;
$t5 = ($l3 == ((float)__s32($l1)));
if ($t5) { break 2; }
} while (false);
$l1 = 0;
do {
$l2 = (int)(__ltu64((__add64(($l5 & 9223372036854775807), -1)), 4503599627370495));
$l0 = ($l2) ? 4294966222 : ((((((__shru64($l5, 52)) & 0xFFFFFFFF)) & 2047) + 4294966221) & 0xFFFFFFFF);
$t6 = (__s32($l0) < __s32(0));
if ($t6) { break 1; }
$t7 = ($l0 > 31);
if ($t7) { break 2; }
$l6 = $l5 << ($l0 & 63);
break 4;
} while (false);
$t8 = ($l0 >= 4294967244);
if ($t8) { break 2; }
} while (false);
$s0 = $l1;
return $s0;
} while (false);
$l6 = $l5 & 4503599627370495;
$l6 = __shru64((($l2) ? $l6 : ($l6 | 4503599627370496)), (((0 - $l0) & 0xFFFFFFFF)));
} while (false);
return (((($l5 < 0)) ? (__sub64(0, $l6)) : $l6) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
