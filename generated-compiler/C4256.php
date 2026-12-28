<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4256 {
public static function f4256($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C4233::f4233($l0, $l1);
do {
do {
do {
$t0 = $l1 + 41; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) + 4294967294) & 0xFFFFFFFF;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } else { break 3; }
} while (false);
$t2 = $l1 + 32; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C4214::f4214($l0, unpack('V', $__astroCompiler_M, $t2)[1]);
break 2;
} while (false);
$t3 = $l1 + 32; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C4216::f4216($l0, unpack('V', $__astroCompiler_M, $t3)[1]);
} while (false);
do {
$t4 = $l1 + 40; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = C6173::f6173(ord($__astroCompiler_M[$t4]));
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$t7 = $l1 + 32; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = (unpack('V', $__astroCompiler_M, $t7)[1]) + 52; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = ((unpack('V', $__astroCompiler_M, $t8)[1]) === 0);
if ($t9) { break 1; }
$l3 = ($l1 + 24) & 0xFFFFFFFF;
C5968::f5968(($l2 + 16) & 0xFFFFFFFF, $l3);
do {
do {
$t10 = $l2 + 16; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l1 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = ($l1 === 0);
if ($t11) { break 1; }
$t12 = $l2 + 28; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l3 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l2 + 24; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l4 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l2 + 20; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l5 = unpack('V', $__astroCompiler_M, $t14)[1];
break 2;
} while (false);
$t15 = $l0 + 308; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l1 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l0 + 304; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l5 = unpack('V', $__astroCompiler_M, $t16)[1];
C6306::f6306(($l2 + 8) & 0xFFFFFFFF, $l3);
$t17 = $l2 + 8; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l4 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l2 + 12; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l3 = unpack('V', $__astroCompiler_M, $t18)[1];
C3087::f3087($l2, $l5, $l1, $l4, $l3, 1114460);
$t19 = $l2 + 4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l5 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l2; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l1 = unpack('V', $__astroCompiler_M, $t20)[1];
} while (false);
$t21 = C4264::f4264($l1, $l5, $l4, $l3);
C3573::f3573(($l0 + 320) & 0xFFFFFFFF, $t21);
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
