<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C820 {
public static function f820($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 5; } elseif ($t1 === 5) { break 7; } elseif ($t1 === 6) { break 7; } elseif ($t1 === 7) { break 6; } else { break 1; }
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C773::f773($l0, unpack('V', $__astroCompiler_M, $t3)[1], unpack('V', $__astroCompiler_M, $t4)[1]);
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l1 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C640::f640(($l2 + 36) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t5)[1], unpack('V', $__astroCompiler_M, $t6)[1]);
C3367::f3367($l2, ($l2 + 36) & 0xFFFFFFFF);
$t7 = $l2; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l2 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C11382::f11382(($l0 + 144) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t7)[1], unpack('V', $__astroCompiler_M, $t8)[1]);
C140::f140(($l2 + 36) & 0xFFFFFFFF);
break 6;
} while (false);
$t9 = $l1 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C787::f787($l0, unpack('V', $__astroCompiler_M, $t9)[1]);
break 5;
} while (false);
$t10 = $l1 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
C792::f792($l0, unpack('V', $__astroCompiler_M, $t10)[1]);
break 4;
} while (false);
$t11 = $l1 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l1 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l1; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l1 + 4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
C773::f773($l0, unpack('V', $__astroCompiler_M, $t12)[1], unpack('V', $__astroCompiler_M, $t13)[1]);
do {
$t14 = $l1 + 8; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = ((ord($__astroCompiler_M[$t14])) !== 64);
if ($t15) { break 1; }
$t16 = $l0 + 400; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l0 + 404; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l1 + 12; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l1 + 16; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
C691::f691(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t16)[1], unpack('V', $__astroCompiler_M, $t17)[1], unpack('V', $__astroCompiler_M, $t18)[1], unpack('V', $__astroCompiler_M, $t19)[1], 1084144);
$t20 = $l2 + 16; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l2 + 20; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
C7170::f7170(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t20)[1], unpack('V', $__astroCompiler_M, $t21)[1]);
$t22 = $l2 + 12; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = unpack('V', $__astroCompiler_M, $t22)[1];
if ($t23) { break 4; }
} while (false);
$l3 = ($l0 + 144) & 0xFFFFFFFF;
C11382::f11382($l3, 1083852, 2);
$t24 = $l0 + 451; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$l4 = ord($__astroCompiler_M[$t24]);
$t25 = $l0 + 451; $t26 = 1; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255);
C793::f793($l0, ($l1 + 8) & 0xFFFFFFFF);
$t27 = $l0 + 451; $t28 = $l4; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255);
C11382::f11382($l3, 1083689, 1);
break 3;
} while (false);
$t29 = $l1 + 4; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l1 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = $l1; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = $l1 + 4; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
C773::f773($l0, unpack('V', $__astroCompiler_M, $t30)[1], unpack('V', $__astroCompiler_M, $t31)[1]);
$l3 = ($l0 + 144) & 0xFFFFFFFF;
C11382::f11382($l3, 1083852, 2);
C772::f772($l0, ($l1 + 8) & 0xFFFFFFFF);
C11382::f11382($l3, 1083689, 1);
break 2;
} while (false);
$t32 = $l1 + 4; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l1 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l1; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = $l1 + 4; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
C773::f773($l0, unpack('V', $__astroCompiler_M, $t33)[1], unpack('V', $__astroCompiler_M, $t34)[1]);
$l0 = ($l0 + 144) & 0xFFFFFFFF;
C11382::f11382($l0, 1084652, 4);
$t35 = $l1 + 8; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = $l1 + 12; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
C640::f640(($l2 + 36) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t35)[1], unpack('V', $__astroCompiler_M, $t36)[1]);
C3367::f3367(($l2 + 24) & 0xFFFFFFFF, ($l2 + 36) & 0xFFFFFFFF);
$t37 = $l2 + 24; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = $l2 + 28; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
C11382::f11382($l0, unpack('V', $__astroCompiler_M, $t37)[1], unpack('V', $__astroCompiler_M, $t38)[1]);
C140::f140(($l2 + 36) & 0xFFFFFFFF);
C11382::f11382($l0, 1084656, 3);
} while (false);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
