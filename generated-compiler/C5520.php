<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5520 {
public static function f5520($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C5426::f5426($l0, 75, $l1);
$t0 = $l0 + 320; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 320; $t2 = (ord($__astroCompiler_M[$t0])) | 2; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
do {
$t3 = C6170::f6170($l1);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
C5902::f5902($l1, $l0);
} while (false);
C5493::f5493($l0, ($l1 + 8) & 0xFFFFFFFF);
C5427::f5427($l0, 1, ($l1 + 92) & 0xFFFFFFFF);
do {
$t5 = $l1 + 32; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) === 0);
if ($t6) { break 1; }
C5564::f5564($l0, ($l1 + 24) & 0xFFFFFFFF);
} while (false);
do {
$t7 = C6169::f6169($l1);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
C5902::f5902($l1, $l0);
} while (false);
do {
$t9 = $l1 + 52; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l3 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = ($l3 === 0);
if ($t10) { break 1; }
C5429::f5429($l0, $l3);
} while (false);
do {
$t11 = $l1 + 56; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ((ord($__astroCompiler_M[$t11])) === 255);
if ($t12) { break 1; }
C5452::f5452($l0, ($l1 + 56) & 0xFFFFFFFF);
} while (false);
do {
$t13 = $l1 + 64; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l3 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = ($l3 === 0);
if ($t14) { break 1; }
C5524::f5524($l0, $l3);
} while (false);
C5931::f5931($l2, ($l1 + 68) & 0xFFFFFFFF);
$t15 = $l2 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l3 = __mul32((unpack('V', $__astroCompiler_M, $t15)[1]), 24);
$t16 = $l2; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l4 = unpack('V', $__astroCompiler_M, $t16)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t17 = ($l3 === 0);
if ($t17) { break 2; }
C5903::f5903($l0, $l4);
$l3 = ($l3 + 4294967272) & 0xFFFFFFFF;
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t18 = $l1 + 84; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C5904::f5904($l0, unpack('V', $__astroCompiler_M, $t18)[1]);
C5428::f5428($l0);
do {
$t19 = $l0 + 322; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = ((ord($__astroCompiler_M[$t19])) !== 1);
if ($t20) { break 1; }
C5835::f5835($l1, $l0);
do {
$t21 = $l0 + 116; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = ord($__astroCompiler_M[$t21]);
if ($t22) { break 1; }
C5860::f5860($l1, $l0);
} while (false);
C5874::f5874($l1, $l0);
} while (false);
C5445::f5445($l0);
$t23 = $l0 + 320; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$t24 = $l0 + 320; $t25 = (ord($__astroCompiler_M[$t23])) & 253; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255);
do {
do {
$t26 = $l0 + 240; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = ((unpack('V', $__astroCompiler_M, $t26)[1]) !== 1);
if ($t27) { break 1; }
$t28 = $l0 + 244; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = $l2 + 12; $t30 = unpack('V', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = C5305::f5305(($l0 + 284) & 0xFFFFFFFF, ($l2 + 12) & 0xFFFFFFFF);
$l3 = $t31;
$t32 = ($l3 === 0);
if ($t32) { break 1; }
$t33 = $l3; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l4 = unpack('V', $__astroCompiler_M, $t33)[1];
$l3 = 1;
break 2;
} while (false);
$l3 = 0;
} while (false);
$t34 = $l0 + 244; $t35 = $l4; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l0 + 240; $t37 = $l3; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
