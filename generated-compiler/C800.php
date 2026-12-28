<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C800 {
public static function f800($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) + 4294967295) & 0xFFFFFFFF;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } else { break 6; }
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l4 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C630::f630(($l3 + 52) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t3)[1]) + 8) & 0xFFFFFFFF);
do {
do {
do {
$t4 = C631::f631(($l3 + 52) & 0xFFFFFFFF, 1084248);
$t5 = $t4;
if ($t5) { break 1; }
$t6 = ($l2 === 0);
if ($t6) { break 2; }
break 5;
} while (false);
$t7 = $l2;
if ($t7) { break 4; }
$t8 = C801::f801($l4);
$t9 = $t8;
if ($t9) { break 2; }
} while (false);
C3367::f3367(($l3 + 32) & 0xFFFFFFFF, ($l3 + 52) & 0xFFFFFFFF);
$l2 = 1;
$t10 = $l3 + 32; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l1 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l3 + 36; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l5 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = C716::f716($l1, $l5, 1081868, 3);
$t13 = $t12;
if ($t13) { break 4; }
$t14 = C716::f716($l1, $l5, 1084256, 8);
$t15 = $t14;
if ($t15) { break 4; }
$t16 = C716::f716($l1, $l5, 1084264, 8);
$l2 = $t16;
break 4;
} while (false);
$t17 = $l0 + 440; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l6 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l0 + 440; $t19 = ($l6 + 1) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l4 + 8; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
C5931::f5931(($l3 + 24) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t20)[1]) + 20) & 0xFFFFFFFF);
$t21 = $l3 + 28; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l5 = ((unpack('V', $__astroCompiler_M, $t21)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t22 = $l3 + 24; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l1 = unpack('V', $__astroCompiler_M, $t22)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t23 = ($l5 === 0);
if ($t23) { break 2; }
do {
$t24 = $l1; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$t25 = ord($__astroCompiler_M[$t24]);
if ($t25) { break 1; }
$t26 = (($l1 + 4) & 0xFFFFFFFF); if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = C757::f757(((unpack('V', $__astroCompiler_M, $t26)[1]) + 8) & 0xFFFFFFFF, 1083223, 9);
$t28 = $t27;
if ($t28) { break 3; }
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t29 = $l4 + 8; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
C5931::f5931(($l3 + 16) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t29)[1]) + 20) & 0xFFFFFFFF);
$t30 = $l3 + 20; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l2 = ((unpack('V', $__astroCompiler_M, $t30)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t31 = $l3 + 16; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l1 = unpack('V', $__astroCompiler_M, $t31)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t32 = ($l2 === 0);
if ($t32) { break 2; }
do {
do {
$t33 = $l1; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$t34 = ord($__astroCompiler_M[$t33]);
if ($t34) { break 1; }
$t35 = (($l1 + 4) & 0xFFFFFFFF); if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = C757::f757(((unpack('V', $__astroCompiler_M, $t35)[1]) + 8) & 0xFFFFFFFF, 1083272, 11);
$t37 = $t36;
if ($t37) { break 2; }
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
do {
$t38 = (($l1 + 4) & 0xFFFFFFFF); if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l1 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l1 + 16; if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$t40 = ord($__astroCompiler_M[$t39]);
if ($t40 === 0) { break 1; } elseif ($t40 === 1) { break 2; } else { break 3; }
} while (false);
$t41 = $l1 + 20; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$t42 = (unpack('V', $__astroCompiler_M, $t41)[1]) + 8; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$t43 = $l3 + 76; $t44 = unpack('P', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
__st64($__astroCompiler_M, $t43, $t44);
$t45 = $l3 + 68; $t46 = 10; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l3 + 64; $t48 = ($l3 + 76) & 0xFFFFFFFF; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
C635::f635(($l3 + 84) & 0xFFFFFFFF, 1078598, ($l3 + 64) & 0xFFFFFFFF);
C802::f802(($l0 + 296) & 0xFFFFFFFF, ($l3 + 84) & 0xFFFFFFFF);
break 2;
} while (false);
$t49 = $l1 + 20; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l1 = unpack('V', $__astroCompiler_M, $t49)[1];
$t50 = $l1 + 8; if ($t50 < 0 || $t50 + 1 > $__astroCompiler_N) __oob($t50);
$t51 = ((ord($__astroCompiler_M[$t50])) === 64);
if ($t51) { break 1; }
C94::f94(($l3 + 84) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
C802::f802(($l0 + 296) & 0xFFFFFFFF, ($l3 + 84) & 0xFFFFFFFF);
} while (false);
do {
do {
$t52 = $l0 + 368; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$t53 = ((unpack('V', $__astroCompiler_M, $t52)[1]) === 4294967295);
if ($t53) { break 1; }
$t54 = $l0 + 376; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = ($l6 >= (unpack('V', $__astroCompiler_M, $t54)[1]));
if ($t55) { break 1; }
$t56 = $l0 + 372; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l1 = ((unpack('V', $__astroCompiler_M, $t56)[1]) + (__mul32($l6, 12))) & 0xFFFFFFFF;
$t57 = $l1; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$t58 = ((unpack('V', $__astroCompiler_M, $t57)[1]) === 4294967295);
if ($t58) { break 1; }
C11742::f11742(($l3 + 64) & 0xFFFFFFFF, $l1);
break 2;
} while (false);
C803::f803(($l3 + 64) & 0xFFFFFFFF, $l4);
} while (false);
$t59 = $l3 + 68; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$t60 = $l3 + 72; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
C7170::f7170(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t59)[1], unpack('V', $__astroCompiler_M, $t60)[1]);
do {
do {
do {
do {
$t61 = $l3 + 12; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l1 = unpack('V', $__astroCompiler_M, $t61)[1];
$t62 = ($l1 === 0);
if ($t62) { break 1; }
$t63 = $l3 + 8; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l2 = unpack('V', $__astroCompiler_M, $t63)[1];
$t64 = $l5;
if ($t64) { break 2; }
$t65 = $l0 + 449; $t66 = 1; if ($t65 < 0 || $t65 + 1 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255);
$t67 = $l0 + 276; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$t68 = $l0 + 280; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$t69 = $l0 + 394; if ($t69 < 0 || $t69 + 1 > $__astroCompiler_N) __oob($t69);
C804::f804(($l3 + 84) & 0xFFFFFFFF, $l2, $l1, unpack('V', $__astroCompiler_M, $t67)[1], unpack('V', $__astroCompiler_M, $t68)[1], ord($__astroCompiler_M[$t69]));
break 3;
} while (false);
do {
$t70 = ($l5 === 0);
if ($t70) { break 1; }
$t71 = ($l2 === 0);
if ($t71) { break 4; }
} while (false);
$t72 = $l0 + 449; $t73 = 1; if ($t72 < 0 || $t72 + 1 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255);
break 3;
} while (false);
C636::f636(($l3 + 84) & 0xFFFFFFFF, $l2, $l1);
} while (false);
C802::f802(($l0 + 284) & 0xFFFFFFFF, ($l3 + 84) & 0xFFFFFFFF);
} while (false);
C20::f20(($l3 + 64) & 0xFFFFFFFF);
break 4;
} while (false);
$t74 = $l1 + 4; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
C5931::f5931(($l3 + 40) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t74)[1]) + 20) & 0xFFFFFFFF);
$t75 = $l3 + 44; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$l1 = ((unpack('V', $__astroCompiler_M, $t75)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t76 = $l3 + 40; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l5 = unpack('V', $__astroCompiler_M, $t76)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t77 = ($l1 === 0);
if ($t77) { break 5; }
C800::f800($l0, $l5, $l2);
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = 1;
} while (false);
C5931::f5931($l3, ($l4 + 12) & 0xFFFFFFFF);
$t78 = $l3 + 4; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l1 = ((unpack('V', $__astroCompiler_M, $t78)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t79 = $l3; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$l5 = unpack('V', $__astroCompiler_M, $t79)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t80 = ($l1 === 0);
if ($t80) { break 2; }
C800::f800($l0, $l5, $l2);
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C140::f140(($l3 + 52) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l3 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
