<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4615 {
public static function f4615($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 308; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 292; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$l5 = (($l3 > $l4)) ? $l3 : $l4;
$t2 = $l1 + 304; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l6 = unpack('V', $__astroCompiler_M, $t2)[1];
$l3 = $l4;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t3 = ($l5 === $l3);
if ($t3) { break 1; }
$t4 = (($l6 + $l3) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l7 = ord($__astroCompiler_M[$t4]);
$t5 = ((($l7 + 4294967287) & 0xFFFFFFFF) < 2);
if ($t5) { break 9; }
do {
$t6 = ($l7 + 4294967264) & 0xFFFFFFFF;
if ($t6 === 0) { break 10; } elseif ($t6 === 1) { break 3; } elseif ($t6 === 2) { break 2; } else { break 1; }
} while (false);
$t7 = ($l7 === 13);
if ($t7) { break 9; }
do {
$t8 = ($l7 + 4294967236) & 0xFFFFFFFF;
if ($t8 === 0) { break 2; } elseif ($t8 === 1) { break 3; } elseif ($t8 === 2) { break 2; } else { break 1; }
} while (false);
do {
$t9 = ($l7 + 4294967173) & 0xFFFFFFFF;
if ($t9 === 0) { break 2; } elseif ($t9 === 1) { break 3; } elseif ($t9 === 2) { break 2; } else { break 1; }
} while (false);
$t10 = ($l7 === 39);
if ($t10) { break 1; }
$t11 = ($l7 !== 96);
if ($t11) { break 2; }
} while (false);
C4022::f4022($l1, 103);
$t12 = $l1 + 288; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$l8 = unpack('P', $__astroCompiler_M, $t12)[1];
do {
$t13 = $l1 + 296; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$l3 = (((unpack('P', $__astroCompiler_M, $t13)[1]) & 0xFFFFFFFF)) & 255;
$t14 = ($l3 + 4294967136) & 0xFFFFFFFF;
if ($t14 === 0) { break 4; } elseif ($t14 === 1) { break 3; } elseif ($t14 === 2) { break 6; } elseif ($t14 === 3) { break 6; } else { break 1; }
} while (false);
$t15 = ($l3 + 4294967189) & 0xFFFFFFFF;
if ($t15 === 0) { break 3; } elseif ($t15 === 1) { break 2; } elseif ($t15 === 2) { break 4; } else { break 2; }
} while (false);
$t16 = $l1 + 548; $t17 = $l4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 48; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l1 + 56; $t20 = ((unpack('V', $__astroCompiler_M, $t18)[1]) + $l3) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
C4029::f4029($l1);
$t21 = $l1 + 288; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$l8 = unpack('P', $__astroCompiler_M, $t21)[1];
$t22 = $l1 + 304; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = $l1 + 308; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
C7106::f7106(($l2 + 24) & 0xFFFFFFFF, ($l8 & 0xFFFFFFFF), ((__shru64($l8, 32)) & 0xFFFFFFFF), unpack('V', $__astroCompiler_M, $t22)[1], unpack('V', $__astroCompiler_M, $t23)[1]);
$t24 = $l2 + 24; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$l9 = unpack('P', $__astroCompiler_M, $t24)[1];
C3604::f3604($l1);
$l3 = 0;
$t25 = $l2 + 60; $t26 = 0; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255);
$t27 = $l2 + 56; $t28 = 4294967295; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l2 + 48; $t30 = 0; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l2 + 40; $t32 = $l9; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
__st64($__astroCompiler_M, $t31, $t32);
$t33 = $l2 + 32; $t34 = $l8; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
$t35 = C3648::f3648($l1, ($l2 + 32) & 0xFFFFFFFF);
$l7 = $t35;
break 6;
} while (false);
$t36 = $l1 + 308; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l3 = ($l8 & 0xFFFFFFFF);
$t37 = ((unpack('V', $__astroCompiler_M, $t36)[1]) <= $l3);
if ($t37) { break 4; }
do {
do {
$t38 = $l1 + 304; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = (((unpack('V', $__astroCompiler_M, $t38)[1]) + $l3) & 0xFFFFFFFF); if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$l7 = ord($__astroCompiler_M[$t39]);
$t40 = ($l7 + 4294967236) & 0xFFFFFFFF;
if ($t40 === 0) { break 6; } elseif ($t40 === 1) { break 2; } elseif ($t40 === 2) { break 6; } else { break 1; }
} while (false);
$t41 = ($l7 === 47);
if ($t41) { break 5; }
$t42 = ($l7 === 125);
if ($t42) { break 5; }
} while (false);
$t43 = $l1 + 48; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = $l1 + 56; $t45 = ((unpack('V', $__astroCompiler_M, $t43)[1]) + $l3) & 0xFFFFFFFF; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
C4029::f4029($l1);
$t46 = $l1 + 288; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$l8 = unpack('P', $__astroCompiler_M, $t46)[1];
$t47 = $l1 + 304; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = $l1 + 308; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
C7106::f7106($l2, ($l8 & 0xFFFFFFFF), ((__shru64($l8, 32)) & 0xFFFFFFFF), unpack('V', $__astroCompiler_M, $t47)[1], unpack('V', $__astroCompiler_M, $t48)[1]);
$t49 = $l2; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$l9 = unpack('P', $__astroCompiler_M, $t49)[1];
C3604::f3604($l1);
$l3 = 0;
$t50 = $l2 + 60; $t51 = 0; if ($t50 < 0 || $t50 + 1 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255);
$t52 = $l2 + 56; $t53 = 4294967295; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l2 + 48; $t55 = 0; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l2 + 40; $t57 = $l9; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
__st64($__astroCompiler_M, $t56, $t57);
$t58 = $l2 + 32; $t59 = $l8; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
__st64($__astroCompiler_M, $t58, $t59);
$t60 = C3648::f3648($l1, ($l2 + 32) & 0xFFFFFFFF);
$l7 = $t60;
break 5;
} while (false);
C4586::f4586(($l2 + 16) & 0xFFFFFFFF, $l1);
$t61 = $l2 + 20; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l7 = unpack('V', $__astroCompiler_M, $t61)[1];
$t62 = $l2 + 16; if ($t62 < 0 || $t62 + 1 > $__astroCompiler_N) __oob($t62);
$l3 = ord($__astroCompiler_M[$t62]);
break 4;
} while (false);
C3604::f3604($l1);
$l3 = 1;
$t63 = C3972::f3972($l1, ($l8 & 0xFFFFFFFF), 0);
$l7 = $t63;
break 3;
} while (false);
C4085::f4085(($l2 + 32) & 0xFFFFFFFF, $l1, 0);
$t64 = C3679::f3679($l1, ($l2 + 32) & 0xFFFFFFFF);
$l3 = $t64;
$t65 = $l1 + 548; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l7 = unpack('V', $__astroCompiler_M, $t65)[1];
$t66 = $l1 + 544; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l5 = unpack('V', $__astroCompiler_M, $t66)[1];
$t67 = $l2 + 80; $t68 = 6; if ($t67 < 0 || $t67 + 1 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255);
$t69 = $l2 + 84; $t70 = $l3; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = C2775::f2775($l5, ($l8 & 0xFFFFFFFF), $l7, ($l2 + 80) & 0xFFFFFFFF);
$l7 = $t71;
$l3 = 1;
break 2;
} while (false);
C3531::f3531(($l2 + 8) & 0xFFFFFFFF, $l1);
$t72 = $l2 + 12; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l7 = unpack('V', $__astroCompiler_M, $t72)[1];
$t73 = $l2 + 8; if ($t73 < 0 || $t73 + 1 > $__astroCompiler_N) __oob($t73);
$l3 = ord($__astroCompiler_M[$t73]);
} while (false);
$t74 = $l0; $t75 = $l3; if ($t74 < 0 || $t74 + 1 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255);
$t76 = $l0 + 4; $t77 = $l7; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 96) & 0xFFFFFFFF;
return;
} while (false);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
