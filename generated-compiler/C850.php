<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C850 {
public static function f850($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroCompiler_G0 - 128) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
$t0 = $l1 + 72; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l5 === 0);
if ($t1) { break 1; }
$t2 = $l1 + 76; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = (unpack('V', $__astroCompiler_M, $t2)[1]) + 20; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
(__indirect(unpack('V', $__astroCompiler_M, $t3)[1], 'I32,I32,I32,I32->'))($l0, $l5, $l2, $l3);
break 2;
} while (false);
do {
$t4 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ((unpack('V', $__astroCompiler_M, $t4)[1]) === 4294967295);
if ($t5) { break 1; }
do {
$t6 = $l1 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = ((unpack('V', $__astroCompiler_M, $t6)[1]) !== 7);
if ($t7) { break 1; }
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = C11702::f11702(unpack('V', $__astroCompiler_M, $t8)[1], 1083216, 7);
$t10 = ($t9 === 0);
if ($t10) { break 2; }
} while (false);
$t11 = C7387::f7387($l2, $l3, 46);
$t12 = ($t11 === 0);
if ($t12) { break 1; }
C3367::f3367(($l4 + 24) & 0xFFFFFFFF, $l1);
$t13 = $l4 + 24; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l4 + 28; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
C11572::f11572(($l4 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t13)[1], unpack('V', $__astroCompiler_M, $t14)[1]);
$t15 = $l4 + 20; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l5 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l4 + 16; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l1 = unpack('V', $__astroCompiler_M, $t16)[1];
C5643::f5643(($l4 + 8) & 0xFFFFFFFF, 1, 0);
$t17 = $l4 + 8; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l4 + 12; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C1164::f1164(($l4 + 32) & 0xFFFFFFFF, ($l1) ? $l1 : (unpack('V', $__astroCompiler_M, $t17)[1]), ($l1) ? $l5 : (unpack('V', $__astroCompiler_M, $t18)[1]), $l2, $l3);
$t19 = $l4 + 40; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l1 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l4 + 36; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l3 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l4 + 52; $t22 = 0; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l4 + 44; $t24 = 17179869184; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
C11565::f11565(($l4 + 56) & 0xFFFFFFFF, $l3, $l1);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C11568::f11568(($l4 + 88) & 0xFFFFFFFF, ($l4 + 56) & 0xFFFFFFFF);
$t25 = $l4 + 88; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$l1 = ord($__astroCompiler_M[$t25]);
$t26 = ($l1 === 255);
if ($t26) { break 2; }
do {
do {
$t27 = (((($l1 > 5)) ? (($l1 + 4294967291) & 0xFFFFFFFF) : 0) + 4294967294) & 0xFFFFFFFF;
if ($t27 === 0) { continue 3; } elseif ($t27 === 1) { break 2; } else { break 1; }
} while (false);
C817::f817(($l4 + 44) & 0xFFFFFFFF, ($l4 + 88) & 0xFFFFFFFF);
continue 2;
} while (false);
do {
$t28 = $l4 + 52; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l1 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = ($l1 === 0);
if ($t29) { break 1; }
do {
$t30 = $l4 + 48; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l3 = ((((unpack('V', $__astroCompiler_M, $t30)[1]) + (__mul32($l1, 28))) & 0xFFFFFFFF) + 4294967268) & 0xFFFFFFFF;
$t31 = ($l3 === 0);
if ($t31) { break 1; }
$t32 = $l3; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$t33 = ((ord($__astroCompiler_M[$t32])) === 8);
if ($t33) { break 2; }
} while (false);
$t34 = $l4 + 52; $t35 = ($l1 + 4294967295) & 0xFFFFFFFF; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
continue 2;
} while (false);
C817::f817(($l4 + 44) & 0xFFFFFFFF, ($l4 + 88) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t36 = $l4 + 48; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l1 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = $l4 + 52; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
C710::f710(($l4 + 116) & 0xFFFFFFFF, $l1, ($l1 + (__mul32((unpack('V', $__astroCompiler_M, $t37)[1]), 28))) & 0xFFFFFFFF);
$t38 = $l4 + 120; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = $l4 + 124; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
C11729::f11729(($l4 + 56) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t38)[1], unpack('V', $__astroCompiler_M, $t39)[1]);
C912::f912(($l4 + 88) & 0xFFFFFFFF, ($l4 + 56) & 0xFFFFFFFF);
C140::f140(($l4 + 56) & 0xFFFFFFFF);
$t40 = $l4 + 92; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = $l4 + 96; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
C118::f118($l0, unpack('V', $__astroCompiler_M, $t40)[1], unpack('V', $__astroCompiler_M, $t41)[1], 92, 1086188);
C20::f20(($l4 + 88) & 0xFFFFFFFF);
C20::f20(($l4 + 116) & 0xFFFFFFFF);
C4679::f4679(($l4 + 44) & 0xFFFFFFFF);
C7345::f7345(($l4 + 44) & 0xFFFFFFFF);
C20::f20(($l4 + 32) & 0xFFFFFFFF);
break 2;
} while (false);
C636::f636($l0, $l2, $l3);
} while (false);
$__astroCompiler_G0 = ($l4 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
