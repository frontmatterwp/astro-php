<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4146 {
public static function f4146($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__astroCompiler_G0 - 240) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l5 + 232; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 224; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l5 + 236; $t6 = unpack('V', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$l6 = 1;
do {
do {
do {
$t7 = (($l3 & 255) + 4294967264) & 0xFFFFFFFF;
if ($t7 === 0) { break 3; } elseif ($t7 === 1) { break 2; } else { break 1; }
} while (false);
C11769::f11769(1117756, 223, 1117868);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = 2;
} while (false);
C3555::f3555(($l5 + 224) & 0xFFFFFFFF, $l6, $l4);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
do {
$t8 = $l1 + 296; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) !== 107);
if ($t9) { break 1; }
$t10 = $l1 + 548; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l3 = unpack('V', $__astroCompiler_M, $t10)[1];
C3612::f3612(($l5 + 48) & 0xFFFFFFFF, $l1);
$t11 = $l1 + 288; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l6 = unpack('V', $__astroCompiler_M, $t11)[1];
C3604::f3604($l1);
$t12 = $l1 + 296; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l4 = ord($__astroCompiler_M[$t12]);
$t13 = ($l4 === 130);
if ($t13) { break 3; }
$t14 = (((($l4 + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t14) { break 2; }
do {
$t15 = ($l4 !== 96);
if ($t15) { break 1; }
C4622::f4622(($l5 + 40) & 0xFFFFFFFF, $l1, $l6);
$t16 = $l5 + 40; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$l4 = ord($__astroCompiler_M[$t16]);
$t17 = ($l4 !== 255);
if ($t17) { break 5; }
} while (false);
__copy($__astroCompiler_M, ($l5 + 144) & 0xFFFFFFFF, ($l5 + 48) & 0xFFFFFFFF, 80);
C3614::f3614($l1, ($l5 + 144) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t18 = $l5 + 228; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = ((unpack('V', $__astroCompiler_M, $t18)[1]) !== 1);
if ($t19) { break 1; }
C2739::f2739(($l5 + 8) & 0xFFFFFFFF, ($l5 + 224) & 0xFFFFFFFF);
$t20 = $l5 + 8; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$l3 = ord($__astroCompiler_M[$t20]);
$t21 = ($l3 === 255);
if ($t21) { break 7; }
$t22 = $l5 + 12; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l6 = unpack('V', $__astroCompiler_M, $t22)[1];
$l1 = 32;
do {
$t23 = ($l3 + 4294967295) & 0xFFFFFFFF;
if ($t23 === 0) { break 4; } elseif ($t23 === 1) { break 3; } else { break 1; }
} while (false);
C11753::f11753(1113514, 40, 1117740);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t24 = $l1 + 548; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l6 = unpack('V', $__astroCompiler_M, $t24)[1];
C7109::f7109(($l5 + 24) & 0xFFFFFFFF, $l2);
$t25 = $l5 + 56; $t26 = 4294967295; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l5 + 24; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$t28 = $l5 + 48; $t29 = unpack('P', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l1 + 548; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
C7109::f7109(($l5 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t30)[1]);
$t31 = $l5 + 152; $t32 = 4294967295; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l5 + 16; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
$t34 = $l5 + 144; $t35 = unpack('P', $__astroCompiler_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
__st64($__astroCompiler_M, $t34, $t35);
$t36 = $l1 + 544; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = C4532::f4532(unpack('V', $__astroCompiler_M, $t36)[1], $l2, $l6, ($l5 + 48) & 0xFFFFFFFF, ($l5 + 224) & 0xFFFFFFFF, ($l5 + 144) & 0xFFFFFFFF);
$l6 = $t37;
} while (false);
$l1 = 33;
} while (false);
$t38 = $l0 + 4; $t39 = $l6; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0; $t41 = $l1; if ($t40 < 0 || $t40 + 1 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255);
$__astroCompiler_G0 = ($l5 + 240) & 0xFFFFFFFF;
return;
} while (false);
C4627::f4627($l1, ($l5 + 224) & 0xFFFFFFFF, $l3, $l6);
$t42 = $l1 + 304; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = $l1 + 288; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$l8 = unpack('P', $__astroCompiler_M, $t43)[1];
$l3 = ($l8 & 0xFFFFFFFF);
$t44 = $l5 + 144; $t45 = ((unpack('V', $__astroCompiler_M, $t42)[1]) + $l3) & 0xFFFFFFFF; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l5 + 148; $t47 = ((((__shru64($l8, 32)) & 0xFFFFFFFF)) - $l3) & 0xFFFFFFFF; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
do {
$t48 = C3936::f3936(($l5 + 144) & 0xFFFFFFFF, 1117684);
$t49 = $t48;
if ($t49) { break 1; }
$t50 = C3978::f3978($l1, $l6, 0);
C3555::f3555(($l5 + 224) & 0xFFFFFFFF, 1, $t50);
break 5;
} while (false);
C4621::f4621($l5, $l1, $l6, 0);
$t51 = $l5 + 4; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
C3555::f3555(($l5 + 224) & 0xFFFFFFFF, 1, unpack('V', $__astroCompiler_M, $t51)[1]);
break 4;
} while (false);
C4627::f4627($l1, ($l5 + 224) & 0xFFFFFFFF, $l3, $l6);
$t52 = C3974::f3974($l1, $l6, 0);
C3555::f3555(($l5 + 224) & 0xFFFFFFFF, 2, $t52);
break 3;
} while (false);
$t53 = $l5 + 44; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l7 = unpack('V', $__astroCompiler_M, $t53)[1];
$t54 = $l5 + 136; $t55 = $l4; if ($t54 < 0 || $t54 + 1 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255);
$t56 = $l5 + 140; $t57 = $l7; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
C4627::f4627($l1, ($l5 + 224) & 0xFFFFFFFF, $l3, $l6);
C6306::f6306(($l5 + 32) & 0xFFFFFFFF, ($l5 + 136) & 0xFFFFFFFF);
$t58 = $l1 + 48; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$t59 = $l5 + 36; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l6 = unpack('V', $__astroCompiler_M, $t59)[1];
$t60 = $l1 + 56; $t61 = ((unpack('V', $__astroCompiler_M, $t58)[1]) + $l6) & 0xFFFFFFFF; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
C3982::f3982(($l5 + 144) & 0xFFFFFFFF, $l1);
$t62 = $l5 + 144; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
$l8 = unpack('P', $__astroCompiler_M, $t62)[1];
$t63 = $l5 + 152; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
$t64 = $l1 + 296; $t65 = unpack('P', $__astroCompiler_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
__st64($__astroCompiler_M, $t64, $t65);
$t66 = $l1 + 288; $t67 = $l8; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
__st64($__astroCompiler_M, $t66, $t67);
$t68 = $l1 + 548; $t69 = $l6; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
C3555::f3555(($l5 + 224) & 0xFFFFFFFF, $l4, $l7);
break 2;
} while (false);
C11809::f11809(1117724);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C3642::f3642(($l5 + 48) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
