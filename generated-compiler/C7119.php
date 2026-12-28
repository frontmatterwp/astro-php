<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7119 {
public static function f7119($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l5 = $l3;
$l6 = $l2;
$l3 = $l1;
$l2 = $l0;
$l0 = $l6;
$l1 = $l5;
$t0 = ($l3 < $l5);
if ($t0) { continue 1; }
break;
}
C7120::f7120(($l4 + 16) & 0xFFFFFFFF, $l6, ($l6 + $l5) & 0xFFFFFFFF);
$t1 = $l4 + 24; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l7 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l4 + 60; $t3 = 0; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
$t4 = $l4 + 56; $t5 = $l7; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l4 + 52; $t7 = 0; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C7121::f7121(($l4 + 28) & 0xFFFFFFFF, ($l4 + 52) & 0xFFFFFFFF);
C7117::f7117(($l4 + 8) & 0xFFFFFFFF, ($l7 + 1) & 0xFFFFFFFF);
$t8 = $l4 + 48; $t9 = 0; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l4 + 8; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l4 + 40; $t12 = unpack('P', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = $l4 + 60; $t14 = 0; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4 + 52; $t16 = $l2; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l4 + 56; $t18 = ($l2 + $l3) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$l8 = ($l7 << (2 & 31)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t19 = C6144::f6144(($l4 + 52) & 0xFFFFFFFF);
$l9 = $t19;
$t20 = ($l9 === 4294967295);
if ($t20) { break 2; }
$l3 = 0;
$t21 = $l4 + 48; $t22 = 0; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l4 + 60; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l5 = ((unpack('V', $__astroCompiler_M, $t23)[1]) + 1) & 0xFFFFFFFF;
$t24 = $l4 + 60; $t25 = $l5; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
C7118::f7118(($l4 + 40) & 0xFFFFFFFF, $l5);
$t26 = $l4 + 20; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l2 = unpack('V', $__astroCompiler_M, $t26)[1];
$l5 = $l8;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t27 = ($l5 === 0);
if ($t27) { break 2; }
$t28 = $l2; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l6 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = C7122::f7122(($l4 + 28) & 0xFFFFFFFF, $l3, 1194692);
$t30 = $t29; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l6 = ((unpack('V', $__astroCompiler_M, $t30)[1]) + ((int)(($l9 !== $l6)))) & 0xFFFFFFFF;
$l1 = ($l3 + 1) & 0xFFFFFFFF;
$t31 = C7122::f7122(($l4 + 28) & 0xFFFFFFFF, $l1, 1194708);
$t32 = $t31; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l0 = ((unpack('V', $__astroCompiler_M, $t32)[1]) + 1) & 0xFFFFFFFF;
$l6 = (($l6 < $l0)) ? $l6 : $l0;
$t33 = C7122::f7122(($l4 + 40) & 0xFFFFFFFF, $l3, 1194724);
$t34 = $t33; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l3 = ((unpack('V', $__astroCompiler_M, $t34)[1]) + 1) & 0xFFFFFFFF;
C7118::f7118(($l4 + 40) & 0xFFFFFFFF, (($l6 < $l3)) ? $l6 : $l3);
$l5 = ($l5 + 4294967292) & 0xFFFFFFFF;
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l3 = $l1;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C3381::f3381(($l4 + 28) & 0xFFFFFFFF, ($l4 + 40) & 0xFFFFFFFF, 3);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t35 = C7122::f7122(($l4 + 28) & 0xFFFFFFFF, $l7, 1194676);
$t36 = $t35; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l3 = unpack('V', $__astroCompiler_M, $t36)[1];
C7103::f7103(($l4 + 40) & 0xFFFFFFFF);
C7103::f7103(($l4 + 28) & 0xFFFFFFFF);
C869::f869(($l4 + 16) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l4 + 64) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
