<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5469 {
public static function f5469($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) + 4294967264) & 0xFFFFFFFF;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } elseif ($t2 === 4) { break 5; } elseif ($t2 === 5) { break 6; } elseif ($t2 === 6) { break 9; } elseif ($t2 === 7) { break 8; } elseif ($t2 === 8) { break 7; } else { break 1; }
} while (false);
C5465::f5465($l0, $l3);
break 9;
} while (false);
C5409::f5409($l0, $l3, $l0);
break 8;
} while (false);
C5401::f5401($l0, $l3);
break 7;
} while (false);
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l0; $t5 = ((unpack('V', $__astroCompiler_M, $t3)[1]) + 2) & 0xFFFFFFFF; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l0 + 8; $t8 = ((unpack('V', $__astroCompiler_M, $t6)[1]) + 1) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l0 + 4; $t11 = ((unpack('V', $__astroCompiler_M, $t9)[1]) + 1) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
do {
$t12 = $l3 + 36; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l1 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = ($l1 === 0);
if ($t13) { break 1; }
C5403::f5403($l0, $l1);
} while (false);
C5414::f5414($l0, ($l3 + 40) & 0xFFFFFFFF);
break 6;
} while (false);
C5536::f5536($l0, $l3);
break 5;
} while (false);
$t14 = $l0 + 8; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l0 + 8; $t16 = ((unpack('V', $__astroCompiler_M, $t14)[1]) + 1) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l0; $t19 = ((unpack('V', $__astroCompiler_M, $t17)[1]) + 3) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l0 + 4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 4; $t22 = ((unpack('V', $__astroCompiler_M, $t20)[1]) + 1) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l3 + 44) & 0xFFFFFFFF);
$t23 = $l2 + 12; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l1 = __mul32((unpack('V', $__astroCompiler_M, $t23)[1]), 28);
$t24 = $l2 + 8; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l3 = ((unpack('V', $__astroCompiler_M, $t24)[1]) + 16) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t25 = ($l1 === 0);
if ($t25) { break 5; }
$t26 = $l0; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l4 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l0; $t28 = ($l4 + 1) & 0xFFFFFFFF; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l0 + 8; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l0 + 8; $t31 = ((unpack('V', $__astroCompiler_M, $t29)[1]) + 1) & 0xFFFFFFFF; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
do {
do {
do {
do {
do {
$t32 = (($l3 + 4294967288) & 0xFFFFFFFF); if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$t33 = ord($__astroCompiler_M[$t32]);
if ($t33 === 0) { break 1; } elseif ($t33 === 1) { break 2; } elseif ($t33 === 2) { break 3; } elseif ($t33 === 3) { break 4; } else { break 1; }
} while (false);
$t34 = $l0; $t35 = ($l4 + 2) & 0xFFFFFFFF; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
break 4;
} while (false);
$t36 = $l0; $t37 = ($l4 + 2) & 0xFFFFFFFF; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
break 3;
} while (false);
$t38 = $l0; $t39 = ($l4 + 2) & 0xFFFFFFFF; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
break 2;
} while (false);
$t40 = (($l3 + 4294967292) & 0xFFFFFFFF); if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
C5494::f5494($l0, unpack('V', $__astroCompiler_M, $t40)[1]);
} while (false);
do {
$t41 = $l3; if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$t42 = ((ord($__astroCompiler_M[$t41])) === 255);
if ($t42) { break 1; }
C5404::f5404($l0, $l3);
} while (false);
$l1 = ($l1 + 4294967268) & 0xFFFFFFFF;
$l3 = ($l3 + 28) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t43 = $l0; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l1 = unpack('V', $__astroCompiler_M, $t43)[1];
$t44 = $l0; $t45 = ($l1 + 2) & 0xFFFFFFFF; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l0 + 8; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = $l0 + 8; $t48 = ((unpack('V', $__astroCompiler_M, $t46)[1]) + 1) & 0xFFFFFFFF; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
do {
do {
do {
$t49 = $l3 + 36; if ($t49 < 0 || $t49 + 1 > $__astroCompiler_N) __oob($t49);
$t50 = ord($__astroCompiler_M[$t49]);
if ($t50 === 0) { break 1; } elseif ($t50 === 1) { break 2; } elseif ($t50 === 2) { break 3; } else { break 1; }
} while (false);
$t51 = $l0; $t52 = ($l1 + 4) & 0xFFFFFFFF; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
break 5;
} while (false);
$t53 = $l0; $t54 = ($l1 + 3) & 0xFFFFFFFF; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l0 + 12; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$t56 = $l0 + 12; $t57 = ((unpack('V', $__astroCompiler_M, $t55)[1]) + 1) & 0xFFFFFFFF; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
break 4;
} while (false);
$t58 = $l3 + 40; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
C5537::f5537($l0, unpack('V', $__astroCompiler_M, $t58)[1]);
break 3;
} while (false);
$t59 = $l0; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$t60 = $l0; $t61 = ((unpack('V', $__astroCompiler_M, $t59)[1]) + 1) & 0xFFFFFFFF; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l0 + 4; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$t63 = $l0 + 4; $t64 = ((unpack('V', $__astroCompiler_M, $t62)[1]) + 1) & 0xFFFFFFFF; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
C5446::f5446($l0, ($l3 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
$t65 = $l0; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l1 = ((unpack('V', $__astroCompiler_M, $t65)[1]) + 2) & 0xFFFFFFFF;
$t66 = $l0 + 4; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l4 = ((unpack('V', $__astroCompiler_M, $t66)[1]) + 1) & 0xFFFFFFFF;
$t67 = $l0 + 8; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$l5 = unpack('V', $__astroCompiler_M, $t67)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t68 = $l3 + 8; if ($t68 < 0 || $t68 + 1 > $__astroCompiler_N) __oob($t68);
$t69 = ord($__astroCompiler_M[$t68]);
if ($t69) { break 1; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t70 = $l0 + 8; $t71 = $l5; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
} while (false);
$t72 = $l0; $t73 = $l1; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l3 + 44; if ($t74 < 0 || $t74 + 1 > $__astroCompiler_N) __oob($t74);
$t75 = C1013::f1013((((ord($__astroCompiler_M[$t74])) === 2)) ? 0 : (($l3 + 44) & 0xFFFFFFFF));
$t76 = $l0 + 4; $t77 = $l4; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l3 + 44; if ($t78 < 0 || $t78 + 1 > $__astroCompiler_N) __oob($t78);
$l6 = ord($__astroCompiler_M[$t78]);
$t79 = ($l6 === 2);
if ($t79) { break 2; }
$l1 = ($l1 + 2) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t80 = $l3 + 48; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l3 = unpack('V', $__astroCompiler_M, $t80)[1];
$t81 = (($l6 & 1) === 0);
if ($t81) { continue 1; }
break;
}
C5446::f5446($l0, $l3);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
