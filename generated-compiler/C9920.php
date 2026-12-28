<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9920 {
public static function f9920($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l6 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
$t0 = $l6 + 28; $t1 = $l3; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 24; $t3 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l6 + 76; $t5 = 0; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C9109::f9109(($l6 + 32) & 0xFFFFFFFF, $l4);
do {
$t6 = $l6 + 32; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = ((unpack('V', $__astroCompiler_M, $t6)[1]) === 4294967294);
if ($t7) { break 1; }
C7435::f7435(($l6 + 32) & 0xFFFFFFFF);
do {
do {
$t8 = $l6 + 72; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l6 + 76; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l7 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = (((($l7 > 1)) ? (unpack('V', $__astroCompiler_M, $t8)[1]) : $l7) === 0);
if ($t10) { break 1; }
$t11 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l4 = unpack('V', $__astroCompiler_M, $t11)[1];
C9217::f9217(($l6 + 16) & 0xFFFFFFFF, $l2, $l3);
$t12 = $l6 + 16; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l6 + 20; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
C10132::f10132(($l6 + 32) & 0xFFFFFFFF, $l4, unpack('V', $__astroCompiler_M, $t12)[1], unpack('V', $__astroCompiler_M, $t13)[1], ($l6 + 68) & 0xFFFFFFFF);
C9272::f9272(($l6 + 32) & 0xFFFFFFFF);
$l4 = 4294967294;
break 2;
} while (false);
C7511::f7511(($l6 + 8) & 0xFFFFFFFF, $l4);
$t14 = $l6 + 8; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = $l0 + 28; $t16 = unpack('P', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
C9258::f9258(($l6 + 68) & 0xFFFFFFFF);
C305::f305(($l6 + 24) & 0xFFFFFFFF);
$l4 = 33;
} while (false);
$t17 = $l0; $t18 = $l4; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$__astroCompiler_G0 = ($l6 + 80) & 0xFFFFFFFF;
return;
} while (false);
$t19 = $l6 + 36; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
C10391::f10391(($l6 + 68) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t19)[1]);
C7435::f7435(($l6 + 32) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
