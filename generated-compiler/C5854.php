<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5854 {
public static function f5854($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
$t0 = $l1 + 116; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = C6175::f6175(unpack('V', $__astroCompiler_M, $t0)[1]);
$t2 = $t1;
if ($t2) { break 1; }
do {
$t3 = C5794::f5794($l1);
$t4 = $t3 & 1;
if ($t4) { break 1; }
$t5 = C5842::f5842(($l0 + 8) & 0xFFFFFFFF, 1153492);
$t6 = ($t5 === 0);
if ($t6) { break 2; }
$t7 = $l1 + 104; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l3 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l1 + 220; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l4 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l1 + 224; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l5 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l2 + 48; $t11 = ($l1 + 204) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l2 + 44; $t13 = $l5; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l2 + 40; $t15 = $l4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l2 + 36; $t17 = $l3; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C5839::f5839(($l2 + 24) & 0xFFFFFFFF, ($l2 + 36) & 0xFFFFFFFF);
$t18 = $l2 + 24; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$l3 = ord($__astroCompiler_M[$t18]);
$t19 = ($l3 === 42);
if ($t19) { break 2; }
$t20 = ($l3 === 255);
if ($t20) { break 4; }
$t21 = ($l3 !== 68);
if ($t21) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 1149544;
$l4 = 3;
do {
do {
do {
do {
$t22 = $l2 + 28; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = (unpack('V', $__astroCompiler_M, $t22)[1]) + 32; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$t24 = ord($__astroCompiler_M[$t23]);
if ($t24 === 0) { break 6; } elseif ($t24 === 1) { break 4; } elseif ($t24 === 2) { break 1; } elseif ($t24 === 3) { break 2; } elseif ($t24 === 4) { break 3; } else { break 6; }
} while (false);
$l3 = 1149547;
$l4 = 5;
break 3;
} while (false);
$l3 = 1149552;
$l4 = 5;
break 2;
} while (false);
$l3 = 1149557;
$l4 = 11;
} while (false);
$t25 = $l0 + 4; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l5 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l0; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l0 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l2 + 56; $t28 = $l4; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l2 + 52; $t30 = $l3; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l2 + 76; $t32 = 10; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l2 + 72; $t34 = ($l2 + 52) & 0xFFFFFFFF; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
C5646::f5646(($l2 + 60) & 0xFFFFFFFF, 1074029, ($l2 + 72) & 0xFFFFFFFF);
$t35 = C6881::f6881(($l2 + 60) & 0xFFFFFFFF);
$t36 = C6877::f6877($t35, $l0, $l5);
C5648::f5648($l1, $t36);
break 2;
} while (false);
do {
$t37 = $l0 + 8; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l3 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l0 + 12; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l4 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = C716::f716($l3, $l4, 1153500, 4);
$t40 = $t39;
if ($t40) { break 1; }
$t41 = C716::f716($l3, $l4, 1153504, 9);
$t42 = ($t41 === 0);
if ($t42) { break 2; }
} while (false);
$l4 = ($l1 + 204) & 0xFFFFFFFF;
$t43 = $l1 + 104; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = C5721::f5721($l4, unpack('V', $__astroCompiler_M, $t43)[1]);
$l3 = $t44;
$t45 = C5713::f5713($l3);
$l5 = $t45;
do {
do {
do {
do {
$t46 = $l3; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$t47 = ((ord($__astroCompiler_M[$t46])) + 4294967229) & 0xFFFFFFFF;
if ($t47 === 0) { break 1; } elseif ($t47 === 1) { break 3; } elseif ($t47 === 2) { break 4; } elseif ($t47 === 3) { break 2; } elseif ($t47 === 4) { break 2; } else { break 4; }
} while (false);
$t48 = C5721::f5721($l4, $l5);
$t49 = C5713::f5713($t48);
C5719::f5719(($l2 + 8) & 0xFFFFFFFF, $l4, $t49);
$t50 = $l2 + 8; if ($t50 < 0 || $t50 + 1 > $__astroCompiler_N) __oob($t50);
$t51 = ((ord($__astroCompiler_M[$t50])) !== 68);
if ($t51) { break 3; }
$t52 = $l2 + 12; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l3 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = ($l3 === 0);
if ($t53) { break 3; }
$t54 = $l3 + 64; if ($t54 < 0 || $t54 + 1 > $__astroCompiler_N) __oob($t54);
$t55 = ((ord($__astroCompiler_M[$t54])) !== 2);
if ($t55) { break 3; }
break 4;
} while (false);
C5719::f5719(($l2 + 16) & 0xFFFFFFFF, $l4, $l5);
$t56 = $l2 + 16; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$t57 = ((ord($__astroCompiler_M[$t56])) !== 68);
if ($t57) { break 2; }
$t58 = $l2 + 20; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l3 = unpack('V', $__astroCompiler_M, $t58)[1];
$t59 = ($l3 === 0);
if ($t59) { break 2; }
$t60 = $l3 + 64; if ($t60 < 0 || $t60 + 1 > $__astroCompiler_N) __oob($t60);
$t61 = ((ord($__astroCompiler_M[$t60])) !== 2);
if ($t61) { break 2; }
break 3;
} while (false);
$t62 = $l3 + 4; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$t63 = (unpack('V', $__astroCompiler_M, $t62)[1]) + 64; if ($t63 < 0 || $t63 + 1 > $__astroCompiler_N) __oob($t63);
$t64 = ((ord($__astroCompiler_M[$t63])) === 2);
if ($t64) { break 2; }
} while (false);
$t65 = $l0 + 8; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$t66 = $l0 + 12; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$t67 = $l0; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$t68 = $l0 + 4; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$t69 = C5822::f5822(unpack('V', $__astroCompiler_M, $t65)[1], unpack('V', $__astroCompiler_M, $t66)[1], unpack('V', $__astroCompiler_M, $t67)[1], unpack('V', $__astroCompiler_M, $t68)[1]);
C5648::f5648($l1, $t69);
} while (false);
$__astroCompiler_G0 = ($l2 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
