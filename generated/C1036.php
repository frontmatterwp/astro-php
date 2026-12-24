<?php
namespace AstroPHP\Internal\Generated;
final class C1036 {
public static function f1036($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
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
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l3 = ord($__astroPHP_M[$t0]);
$t1 = $l3;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 4; } elseif ($t1 === 3) { break 5; } elseif ($t1 === 4) { break 6; } elseif ($t1 === 5) { break 7; } elseif ($t1 === 6) { break 8; } elseif ($t1 === 7) { break 9; } elseif ($t1 === 8) { break 10; } elseif ($t1 === 9) { break 11; } elseif ($t1 === 10) { break 12; } elseif ($t1 === 11) { break 13; } elseif ($t1 === 12) { break 14; } elseif ($t1 === 13) { break 15; } elseif ($t1 === 14) { break 16; } elseif ($t1 === 15) { break 17; } elseif ($t1 === 16) { break 18; } elseif ($t1 === 17) { break 19; } elseif ($t1 === 18) { break 1; } elseif ($t1 === 19) { break 1; } elseif ($t1 === 20) { break 1; } elseif ($t1 === 21) { break 1; } elseif ($t1 === 22) { break 1; } elseif ($t1 === 23) { break 1; } elseif ($t1 === 24) { break 1; } elseif ($t1 === 25) { break 1; } elseif ($t1 === 26) { break 1; } elseif ($t1 === 27) { break 1; } elseif ($t1 === 28) { break 1; } elseif ($t1 === 29) { break 1; } elseif ($t1 === 30) { break 1; } elseif ($t1 === 31) { break 1; } elseif ($t1 === 32) { break 20; } elseif ($t1 === 33) { break 20; } elseif ($t1 === 34) { break 20; } elseif ($t1 === 35) { break 20; } elseif ($t1 === 36) { break 20; } elseif ($t1 === 37) { break 20; } elseif ($t1 === 38) { break 20; } elseif ($t1 === 39) { break 20; } elseif ($t1 === 40) { break 20; } elseif ($t1 === 41) { break 1; } elseif ($t1 === 42) { break 1; } elseif ($t1 === 43) { break 1; } elseif ($t1 === 44) { break 1; } elseif ($t1 === 45) { break 1; } elseif ($t1 === 46) { break 1; } elseif ($t1 === 47) { break 1; } elseif ($t1 === 48) { break 1; } elseif ($t1 === 49) { break 1; } elseif ($t1 === 50) { break 1; } elseif ($t1 === 51) { break 1; } elseif ($t1 === 52) { break 1; } elseif ($t1 === 53) { break 1; } elseif ($t1 === 54) { break 1; } elseif ($t1 === 55) { break 1; } elseif ($t1 === 56) { break 1; } elseif ($t1 === 57) { break 1; } elseif ($t1 === 58) { break 1; } elseif ($t1 === 59) { break 1; } elseif ($t1 === 60) { break 1; } elseif ($t1 === 61) { break 1; } elseif ($t1 === 62) { break 1; } elseif ($t1 === 63) { break 1; } elseif ($t1 === 64) { break 21; } elseif ($t1 === 65) { break 21; } elseif ($t1 === 66) { break 21; } elseif ($t1 === 67) { break 21; } elseif ($t1 === 68) { break 21; } elseif ($t1 === 69) { break 21; } else { break 2; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l1 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l1 === 0);
if ($t4) { break 1; }
do {
$t5 = $l0 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t5)[1])) & 0xFFFFFFFF;
$t6 = $l0 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ($l1 < (unpack('V', $__astroPHP_M, $t6)[1]));
if ($t7) { break 1; }
C1028::f1028($l0, $l4);
break 2;
} while (false);
$t8 = $l0 + 16; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l4; $t10 = ((unpack('V', $__astroPHP_M, $t8)[1]) + $l1) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
} while (false);
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF);
do {
$t11 = $l2 + 12; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l1 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = ($l1 === 0);
if ($t12) { break 1; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t13 = $l2 + 8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l3 = unpack('V', $__astroPHP_M, $t13)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C1036::f1036($l0, $l3);
$l5 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l5;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t14 = $l5;
if ($t14) { continue 1; }
break;
}
} while (false);
$t15 = $l4 + 4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l1 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = ($l1 === 0);
if ($t16) { break 20; }
do {
$t17 = $l0 + 8; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t17)[1])) & 0xFFFFFFFF;
$t18 = $l0 + 12; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = ($l1 < (unpack('V', $__astroPHP_M, $t18)[1]));
if ($t19) { break 1; }
C1028::f1028($l0, ($l4 + 4) & 0xFFFFFFFF);
break 21;
} while (false);
$t20 = $l0 + 16; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l4 + 4; $t22 = ((unpack('V', $__astroPHP_M, $t20)[1]) + $l1) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
break 20;
} while (false);
$t23 = $l1 + 4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
C1054::f1054($l0, unpack('V', $__astroPHP_M, $t23)[1]);
break 19;
} while (false);
$t24 = $l1 + 4; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
C1054::f1054($l0, unpack('V', $__astroPHP_M, $t24)[1]);
break 18;
} while (false);
do {
$t25 = $l1 + 4; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l1 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = $l1; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l3 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = ($l3 === 0);
if ($t27) { break 1; }
do {
$t28 = $l0 + 8; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t28)[1])) & 0xFFFFFFFF;
$t29 = $l0 + 12; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = ($l3 < (unpack('V', $__astroPHP_M, $t29)[1]));
if ($t30) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t31 = $l0 + 16; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l1; $t33 = ((unpack('V', $__astroPHP_M, $t31)[1]) + $l3) & 0xFFFFFFFF; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
} while (false);
$t34 = $l1 + 4; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l3 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = ($l3 === 0);
if ($t35) { break 17; }
do {
$t36 = $l0 + 8; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t36)[1])) & 0xFFFFFFFF;
$t37 = $l0 + 12; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = ($l3 < (unpack('V', $__astroPHP_M, $t37)[1]));
if ($t38) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
break 18;
} while (false);
$t39 = $l0 + 16; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = $l1 + 4; $t41 = ((unpack('V', $__astroPHP_M, $t39)[1]) + $l3) & 0xFFFFFFFF; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
break 17;
} while (false);
do {
$t42 = $l1 + 4; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l1 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = $l1; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l3 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = ($l3 === 0);
if ($t44) { break 1; }
do {
$t45 = $l0 + 8; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t45)[1])) & 0xFFFFFFFF;
$t46 = $l0 + 12; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = ($l3 < (unpack('V', $__astroPHP_M, $t46)[1]));
if ($t47) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t48 = $l0 + 16; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = $l1; $t50 = ((unpack('V', $__astroPHP_M, $t48)[1]) + $l3) & 0xFFFFFFFF; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
} while (false);
C1036::f1036($l0, ($l1 + 8) & 0xFFFFFFFF);
C1029::f1029($l0, ($l1 + 16) & 0xFFFFFFFF);
$t51 = $l1 + 4; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l3 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = ($l3 === 0);
if ($t52) { break 16; }
do {
$t53 = $l0 + 8; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t53)[1])) & 0xFFFFFFFF;
$t54 = $l0 + 12; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = ($l3 < (unpack('V', $__astroPHP_M, $t54)[1]));
if ($t55) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
break 17;
} while (false);
$t56 = $l0 + 16; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = $l1 + 4; $t58 = ((unpack('V', $__astroPHP_M, $t56)[1]) + $l3) & 0xFFFFFFFF; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
break 16;
} while (false);
do {
$t59 = $l1 + 4; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l1 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = $l1; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l3 = unpack('V', $__astroPHP_M, $t60)[1];
$t61 = ($l3 === 0);
if ($t61) { break 1; }
do {
$t62 = $l0 + 8; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t62)[1])) & 0xFFFFFFFF;
$t63 = $l0 + 12; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$t64 = ($l3 < (unpack('V', $__astroPHP_M, $t63)[1]));
if ($t64) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t65 = $l0 + 16; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$t66 = $l1; $t67 = ((unpack('V', $__astroPHP_M, $t65)[1]) + $l3) & 0xFFFFFFFF; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
} while (false);
$t68 = $l1 + 4; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l3 = unpack('V', $__astroPHP_M, $t68)[1];
$t69 = ($l3 === 0);
if ($t69) { break 15; }
do {
$t70 = $l0 + 8; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t70)[1])) & 0xFFFFFFFF;
$t71 = $l0 + 12; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = ($l3 < (unpack('V', $__astroPHP_M, $t71)[1]));
if ($t72) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
break 16;
} while (false);
$t73 = $l0 + 16; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$t74 = $l1 + 4; $t75 = ((unpack('V', $__astroPHP_M, $t73)[1]) + $l3) & 0xFFFFFFFF; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
break 15;
} while (false);
do {
$t76 = $l1 + 4; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l1 = unpack('V', $__astroPHP_M, $t76)[1];
$t77 = $l1; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l3 = unpack('V', $__astroPHP_M, $t77)[1];
$t78 = ($l3 === 0);
if ($t78) { break 1; }
do {
$t79 = $l0 + 8; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t79)[1])) & 0xFFFFFFFF;
$t80 = $l0 + 12; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$t81 = ($l3 < (unpack('V', $__astroPHP_M, $t80)[1]));
if ($t81) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t82 = $l0 + 16; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$t83 = $l1; $t84 = ((unpack('V', $__astroPHP_M, $t82)[1]) + $l3) & 0xFFFFFFFF; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
} while (false);
C1029::f1029($l0, ($l1 + 8) & 0xFFFFFFFF);
$t85 = $l1 + 4; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l3 = unpack('V', $__astroPHP_M, $t85)[1];
$t86 = ($l3 === 0);
if ($t86) { break 14; }
do {
$t87 = $l0 + 8; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t87)[1])) & 0xFFFFFFFF;
$t88 = $l0 + 12; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$t89 = ($l3 < (unpack('V', $__astroPHP_M, $t88)[1]));
if ($t89) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
break 15;
} while (false);
$t90 = $l0 + 16; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$t91 = $l1 + 4; $t92 = ((unpack('V', $__astroPHP_M, $t90)[1]) + $l3) & 0xFFFFFFFF; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
break 14;
} while (false);
do {
$t93 = $l1 + 4; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$l1 = unpack('V', $__astroPHP_M, $t93)[1];
$t94 = $l1; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l3 = unpack('V', $__astroPHP_M, $t94)[1];
$t95 = ($l3 === 0);
if ($t95) { break 1; }
do {
$t96 = $l0 + 8; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t96)[1])) & 0xFFFFFFFF;
$t97 = $l0 + 12; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$t98 = ($l3 < (unpack('V', $__astroPHP_M, $t97)[1]));
if ($t98) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t99 = $l0 + 16; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$t100 = $l1; $t101 = ((unpack('V', $__astroPHP_M, $t99)[1]) + $l3) & 0xFFFFFFFF; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255); $__astroPHP_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroPHP_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroPHP_M[$t100 + 3] = chr(($t101 >> 24) & 255);
} while (false);
C1055::f1055($l0, ($l1 + 8) & 0xFFFFFFFF);
C1029::f1029($l0, ($l1 + 16) & 0xFFFFFFFF);
C1036::f1036($l0, ($l1 + 24) & 0xFFFFFFFF);
$t102 = $l1 + 4; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$l3 = unpack('V', $__astroPHP_M, $t102)[1];
$t103 = ($l3 === 0);
if ($t103) { break 13; }
do {
$t104 = $l0 + 8; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t104)[1])) & 0xFFFFFFFF;
$t105 = $l0 + 12; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$t106 = ($l3 < (unpack('V', $__astroPHP_M, $t105)[1]));
if ($t106) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
break 14;
} while (false);
$t107 = $l0 + 16; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$t108 = $l1 + 4; $t109 = ((unpack('V', $__astroPHP_M, $t107)[1]) + $l3) & 0xFFFFFFFF; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
break 13;
} while (false);
do {
$t110 = $l1 + 4; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$l1 = unpack('V', $__astroPHP_M, $t110)[1];
$t111 = $l1; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$l3 = unpack('V', $__astroPHP_M, $t111)[1];
$t112 = ($l3 === 0);
if ($t112) { break 1; }
do {
$t113 = $l0 + 8; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t113)[1])) & 0xFFFFFFFF;
$t114 = $l0 + 12; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$t115 = ($l3 < (unpack('V', $__astroPHP_M, $t114)[1]));
if ($t115) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t116 = $l0 + 16; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$t117 = $l1; $t118 = ((unpack('V', $__astroPHP_M, $t116)[1]) + $l3) & 0xFFFFFFFF; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$__astroPHP_M[$t117] = chr($t118 & 255); $__astroPHP_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroPHP_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroPHP_M[$t117 + 3] = chr(($t118 >> 24) & 255);
} while (false);
C1055::f1055($l0, ($l1 + 8) & 0xFFFFFFFF);
C1029::f1029($l0, ($l1 + 16) & 0xFFFFFFFF);
C1036::f1036($l0, ($l1 + 24) & 0xFFFFFFFF);
$t119 = $l1 + 4; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$l3 = unpack('V', $__astroPHP_M, $t119)[1];
$t120 = ($l3 === 0);
if ($t120) { break 12; }
do {
$t121 = $l0 + 8; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t121)[1])) & 0xFFFFFFFF;
$t122 = $l0 + 12; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$t123 = ($l3 < (unpack('V', $__astroPHP_M, $t122)[1]));
if ($t123) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
break 13;
} while (false);
$t124 = $l0 + 16; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$t125 = $l1 + 4; $t126 = ((unpack('V', $__astroPHP_M, $t124)[1]) + $l3) & 0xFFFFFFFF; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$__astroPHP_M[$t125] = chr($t126 & 255); $__astroPHP_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroPHP_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroPHP_M[$t125 + 3] = chr(($t126 >> 24) & 255);
break 12;
} while (false);
do {
$t127 = $l1 + 4; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$l1 = unpack('V', $__astroPHP_M, $t127)[1];
$t128 = $l1; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$l3 = unpack('V', $__astroPHP_M, $t128)[1];
$t129 = ($l3 === 0);
if ($t129) { break 1; }
do {
$t130 = $l0 + 8; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t130)[1])) & 0xFFFFFFFF;
$t131 = $l0 + 12; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$t132 = ($l3 < (unpack('V', $__astroPHP_M, $t131)[1]));
if ($t132) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t133 = $l0 + 16; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$t134 = $l1; $t135 = ((unpack('V', $__astroPHP_M, $t133)[1]) + $l3) & 0xFFFFFFFF; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$__astroPHP_M[$t134] = chr($t135 & 255); $__astroPHP_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroPHP_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroPHP_M[$t134 + 3] = chr(($t135 >> 24) & 255);
} while (false);
do {
$t136 = $l1 + 8; if ($t136 < 0 || $t136 + 1 > $__astroPHP_N) __oob($t136);
$t137 = ((ord($__astroPHP_M[$t136])) === 255);
if ($t137) { break 1; }
C1056::f1056($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t138 = $l1 + 16; if ($t138 < 0 || $t138 + 1 > $__astroPHP_N) __oob($t138);
$t139 = ((ord($__astroPHP_M[$t138])) === 255);
if ($t139) { break 1; }
C1029::f1029($l0, ($l1 + 16) & 0xFFFFFFFF);
} while (false);
do {
$t140 = $l1 + 24; if ($t140 < 0 || $t140 + 1 > $__astroPHP_N) __oob($t140);
$t141 = ((ord($__astroPHP_M[$t140])) === 255);
if ($t141) { break 1; }
C1029::f1029($l0, ($l1 + 24) & 0xFFFFFFFF);
} while (false);
C1036::f1036($l0, ($l1 + 32) & 0xFFFFFFFF);
$t142 = $l1 + 4; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
$l3 = unpack('V', $__astroPHP_M, $t142)[1];
$t143 = ($l3 === 0);
if ($t143) { break 11; }
do {
$t144 = $l0 + 8; if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t144)[1])) & 0xFFFFFFFF;
$t145 = $l0 + 12; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$t146 = ($l3 < (unpack('V', $__astroPHP_M, $t145)[1]));
if ($t146) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
break 12;
} while (false);
$t147 = $l0 + 16; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$t148 = $l1 + 4; $t149 = ((unpack('V', $__astroPHP_M, $t147)[1]) + $l3) & 0xFFFFFFFF; if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$__astroPHP_M[$t148] = chr($t149 & 255); $__astroPHP_M[$t148 + 1] = chr(($t149 >> 8) & 255); $__astroPHP_M[$t148 + 2] = chr(($t149 >> 16) & 255); $__astroPHP_M[$t148 + 3] = chr(($t149 >> 24) & 255);
break 11;
} while (false);
do {
$t150 = $l1 + 4; if ($t150 < 0 || $t150 + 4 > $__astroPHP_N) __oob($t150);
$l1 = unpack('V', $__astroPHP_M, $t150)[1];
$t151 = $l1; if ($t151 < 0 || $t151 + 4 > $__astroPHP_N) __oob($t151);
$l3 = unpack('V', $__astroPHP_M, $t151)[1];
$t152 = ($l3 === 0);
if ($t152) { break 1; }
do {
$t153 = $l0 + 8; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t153)[1])) & 0xFFFFFFFF;
$t154 = $l0 + 12; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
$t155 = ($l3 < (unpack('V', $__astroPHP_M, $t154)[1]));
if ($t155) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t156 = $l0 + 16; if ($t156 < 0 || $t156 + 4 > $__astroPHP_N) __oob($t156);
$t157 = $l1; $t158 = ((unpack('V', $__astroPHP_M, $t156)[1]) + $l3) & 0xFFFFFFFF; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$__astroPHP_M[$t157] = chr($t158 & 255); $__astroPHP_M[$t157 + 1] = chr(($t158 >> 8) & 255); $__astroPHP_M[$t157 + 2] = chr(($t158 >> 16) & 255); $__astroPHP_M[$t157 + 3] = chr(($t158 >> 24) & 255);
} while (false);
C1029::f1029($l0, ($l1 + 8) & 0xFFFFFFFF);
C1036::f1036($l0, ($l1 + 16) & 0xFFFFFFFF);
do {
$t159 = $l1 + 24; if ($t159 < 0 || $t159 + 1 > $__astroPHP_N) __oob($t159);
$t160 = ((ord($__astroPHP_M[$t159])) === 255);
if ($t160) { break 1; }
C1036::f1036($l0, ($l1 + 24) & 0xFFFFFFFF);
} while (false);
$t161 = $l1 + 4; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$l3 = unpack('V', $__astroPHP_M, $t161)[1];
$t162 = ($l3 === 0);
if ($t162) { break 10; }
do {
$t163 = $l0 + 8; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t163)[1])) & 0xFFFFFFFF;
$t164 = $l0 + 12; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$t165 = ($l3 < (unpack('V', $__astroPHP_M, $t164)[1]));
if ($t165) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
break 11;
} while (false);
$t166 = $l0 + 16; if ($t166 < 0 || $t166 + 4 > $__astroPHP_N) __oob($t166);
$t167 = $l1 + 4; $t168 = ((unpack('V', $__astroPHP_M, $t166)[1]) + $l3) & 0xFFFFFFFF; if ($t167 < 0 || $t167 + 4 > $__astroPHP_N) __oob($t167);
$__astroPHP_M[$t167] = chr($t168 & 255); $__astroPHP_M[$t167 + 1] = chr(($t168 >> 8) & 255); $__astroPHP_M[$t167 + 2] = chr(($t168 >> 16) & 255); $__astroPHP_M[$t167 + 3] = chr(($t168 >> 24) & 255);
break 10;
} while (false);
do {
$t169 = $l1 + 4; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$l1 = unpack('V', $__astroPHP_M, $t169)[1];
$t170 = $l1; if ($t170 < 0 || $t170 + 4 > $__astroPHP_N) __oob($t170);
$l3 = unpack('V', $__astroPHP_M, $t170)[1];
$t171 = ($l3 === 0);
if ($t171) { break 1; }
do {
$t172 = $l0 + 8; if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t172)[1])) & 0xFFFFFFFF;
$t173 = $l0 + 12; if ($t173 < 0 || $t173 + 4 > $__astroPHP_N) __oob($t173);
$t174 = ($l3 < (unpack('V', $__astroPHP_M, $t173)[1]));
if ($t174) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t175 = $l0 + 16; if ($t175 < 0 || $t175 + 4 > $__astroPHP_N) __oob($t175);
$t176 = $l1; $t177 = ((unpack('V', $__astroPHP_M, $t175)[1]) + $l3) & 0xFFFFFFFF; if ($t176 < 0 || $t176 + 4 > $__astroPHP_N) __oob($t176);
$__astroPHP_M[$t176] = chr($t177 & 255); $__astroPHP_M[$t176 + 1] = chr(($t177 >> 8) & 255); $__astroPHP_M[$t176 + 2] = chr(($t177 >> 16) & 255); $__astroPHP_M[$t176 + 3] = chr(($t177 >> 24) & 255);
} while (false);
do {
$t178 = $l1 + 8; if ($t178 < 0 || $t178 + 4 > $__astroPHP_N) __oob($t178);
$l3 = unpack('V', $__astroPHP_M, $t178)[1];
$t179 = ($l3 === 0);
if ($t179) { break 1; }
do {
$t180 = $l0 + 8; if ($t180 < 0 || $t180 + 4 > $__astroPHP_N) __oob($t180);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t180)[1])) & 0xFFFFFFFF;
$t181 = $l0 + 12; if ($t181 < 0 || $t181 + 4 > $__astroPHP_N) __oob($t181);
$t182 = ($l3 < (unpack('V', $__astroPHP_M, $t181)[1]));
if ($t182) { break 1; }
C1028::f1028($l0, ($l1 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t183 = $l0 + 16; if ($t183 < 0 || $t183 + 4 > $__astroPHP_N) __oob($t183);
$t184 = $l1 + 8; $t185 = ((unpack('V', $__astroPHP_M, $t183)[1]) + $l3) & 0xFFFFFFFF; if ($t184 < 0 || $t184 + 4 > $__astroPHP_N) __oob($t184);
$__astroPHP_M[$t184] = chr($t185 & 255); $__astroPHP_M[$t184 + 1] = chr(($t185 >> 8) & 255); $__astroPHP_M[$t184 + 2] = chr(($t185 >> 16) & 255); $__astroPHP_M[$t184 + 3] = chr(($t185 >> 24) & 255);
} while (false);
do {
$t186 = $l1 + 12; if ($t186 < 0 || $t186 + 4 > $__astroPHP_N) __oob($t186);
$l3 = unpack('V', $__astroPHP_M, $t186)[1];
$t187 = ($l3 === 0);
if ($t187) { break 1; }
do {
$t188 = $l0 + 8; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t188)[1])) & 0xFFFFFFFF;
$t189 = $l0 + 12; if ($t189 < 0 || $t189 + 4 > $__astroPHP_N) __oob($t189);
$t190 = ($l3 < (unpack('V', $__astroPHP_M, $t189)[1]));
if ($t190) { break 1; }
C1028::f1028($l0, ($l1 + 12) & 0xFFFFFFFF);
break 2;
} while (false);
$t191 = $l0 + 16; if ($t191 < 0 || $t191 + 4 > $__astroPHP_N) __oob($t191);
$t192 = $l1 + 12; $t193 = ((unpack('V', $__astroPHP_M, $t191)[1]) + $l3) & 0xFFFFFFFF; if ($t192 < 0 || $t192 + 4 > $__astroPHP_N) __oob($t192);
$__astroPHP_M[$t192] = chr($t193 & 255); $__astroPHP_M[$t192 + 1] = chr(($t193 >> 8) & 255); $__astroPHP_M[$t192 + 2] = chr(($t193 >> 16) & 255); $__astroPHP_M[$t192 + 3] = chr(($t193 >> 24) & 255);
} while (false);
C1036::f1036($l0, ($l1 + 32) & 0xFFFFFFFF);
$t194 = $l1 + 4; if ($t194 < 0 || $t194 + 4 > $__astroPHP_N) __oob($t194);
$l3 = unpack('V', $__astroPHP_M, $t194)[1];
$t195 = ($l3 === 0);
if ($t195) { break 9; }
do {
$t196 = $l0 + 8; if ($t196 < 0 || $t196 + 4 > $__astroPHP_N) __oob($t196);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t196)[1])) & 0xFFFFFFFF;
$t197 = $l0 + 12; if ($t197 < 0 || $t197 + 4 > $__astroPHP_N) __oob($t197);
$t198 = ($l3 < (unpack('V', $__astroPHP_M, $t197)[1]));
if ($t198) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
break 10;
} while (false);
$t199 = $l0 + 16; if ($t199 < 0 || $t199 + 4 > $__astroPHP_N) __oob($t199);
$t200 = $l1 + 4; $t201 = ((unpack('V', $__astroPHP_M, $t199)[1]) + $l3) & 0xFFFFFFFF; if ($t200 < 0 || $t200 + 4 > $__astroPHP_N) __oob($t200);
$__astroPHP_M[$t200] = chr($t201 & 255); $__astroPHP_M[$t200 + 1] = chr(($t201 >> 8) & 255); $__astroPHP_M[$t200 + 2] = chr(($t201 >> 16) & 255); $__astroPHP_M[$t200 + 3] = chr(($t201 >> 24) & 255);
break 9;
} while (false);
do {
$t202 = $l1 + 4; if ($t202 < 0 || $t202 + 4 > $__astroPHP_N) __oob($t202);
$l1 = unpack('V', $__astroPHP_M, $t202)[1];
$t203 = $l1; if ($t203 < 0 || $t203 + 4 > $__astroPHP_N) __oob($t203);
$l3 = unpack('V', $__astroPHP_M, $t203)[1];
$t204 = ($l3 === 0);
if ($t204) { break 1; }
do {
$t205 = $l0 + 8; if ($t205 < 0 || $t205 + 4 > $__astroPHP_N) __oob($t205);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t205)[1])) & 0xFFFFFFFF;
$t206 = $l0 + 12; if ($t206 < 0 || $t206 + 4 > $__astroPHP_N) __oob($t206);
$t207 = ($l3 < (unpack('V', $__astroPHP_M, $t206)[1]));
if ($t207) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t208 = $l0 + 16; if ($t208 < 0 || $t208 + 4 > $__astroPHP_N) __oob($t208);
$t209 = $l1; $t210 = ((unpack('V', $__astroPHP_M, $t208)[1]) + $l3) & 0xFFFFFFFF; if ($t209 < 0 || $t209 + 4 > $__astroPHP_N) __oob($t209);
$__astroPHP_M[$t209] = chr($t210 & 255); $__astroPHP_M[$t209 + 1] = chr(($t210 >> 8) & 255); $__astroPHP_M[$t209 + 2] = chr(($t210 >> 16) & 255); $__astroPHP_M[$t209 + 3] = chr(($t210 >> 24) & 255);
} while (false);
do {
$t211 = $l1 + 8; if ($t211 < 0 || $t211 + 1 > $__astroPHP_N) __oob($t211);
$t212 = ((ord($__astroPHP_M[$t211])) === 255);
if ($t212) { break 1; }
C1029::f1029($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
$t213 = $l1 + 4; if ($t213 < 0 || $t213 + 4 > $__astroPHP_N) __oob($t213);
$l3 = unpack('V', $__astroPHP_M, $t213)[1];
$t214 = ($l3 === 0);
if ($t214) { break 8; }
do {
$t215 = $l0 + 8; if ($t215 < 0 || $t215 + 4 > $__astroPHP_N) __oob($t215);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t215)[1])) & 0xFFFFFFFF;
$t216 = $l0 + 12; if ($t216 < 0 || $t216 + 4 > $__astroPHP_N) __oob($t216);
$t217 = ($l3 < (unpack('V', $__astroPHP_M, $t216)[1]));
if ($t217) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
break 9;
} while (false);
$t218 = $l0 + 16; if ($t218 < 0 || $t218 + 4 > $__astroPHP_N) __oob($t218);
$t219 = $l1 + 4; $t220 = ((unpack('V', $__astroPHP_M, $t218)[1]) + $l3) & 0xFFFFFFFF; if ($t219 < 0 || $t219 + 4 > $__astroPHP_N) __oob($t219);
$__astroPHP_M[$t219] = chr($t220 & 255); $__astroPHP_M[$t219 + 1] = chr(($t220 >> 8) & 255); $__astroPHP_M[$t219 + 2] = chr(($t220 >> 16) & 255); $__astroPHP_M[$t219 + 3] = chr(($t220 >> 24) & 255);
break 8;
} while (false);
do {
$t221 = $l1 + 4; if ($t221 < 0 || $t221 + 4 > $__astroPHP_N) __oob($t221);
$l1 = unpack('V', $__astroPHP_M, $t221)[1];
$t222 = $l1; if ($t222 < 0 || $t222 + 4 > $__astroPHP_N) __oob($t222);
$l3 = unpack('V', $__astroPHP_M, $t222)[1];
$t223 = ($l3 === 0);
if ($t223) { break 1; }
do {
$t224 = $l0 + 8; if ($t224 < 0 || $t224 + 4 > $__astroPHP_N) __oob($t224);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t224)[1])) & 0xFFFFFFFF;
$t225 = $l0 + 12; if ($t225 < 0 || $t225 + 4 > $__astroPHP_N) __oob($t225);
$t226 = ($l3 < (unpack('V', $__astroPHP_M, $t225)[1]));
if ($t226) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t227 = $l0 + 16; if ($t227 < 0 || $t227 + 4 > $__astroPHP_N) __oob($t227);
$t228 = $l1; $t229 = ((unpack('V', $__astroPHP_M, $t227)[1]) + $l3) & 0xFFFFFFFF; if ($t228 < 0 || $t228 + 4 > $__astroPHP_N) __oob($t228);
$__astroPHP_M[$t228] = chr($t229 & 255); $__astroPHP_M[$t228 + 1] = chr(($t229 >> 8) & 255); $__astroPHP_M[$t228 + 2] = chr(($t229 >> 16) & 255); $__astroPHP_M[$t228 + 3] = chr(($t229 >> 24) & 255);
} while (false);
C1029::f1029($l0, ($l1 + 8) & 0xFFFFFFFF);
C1057::f1057($l0, ($l1 + 16) & 0xFFFFFFFF);
$t230 = $l1 + 4; if ($t230 < 0 || $t230 + 4 > $__astroPHP_N) __oob($t230);
$l3 = unpack('V', $__astroPHP_M, $t230)[1];
$t231 = ($l3 === 0);
if ($t231) { break 7; }
do {
$t232 = $l0 + 8; if ($t232 < 0 || $t232 + 4 > $__astroPHP_N) __oob($t232);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t232)[1])) & 0xFFFFFFFF;
$t233 = $l0 + 12; if ($t233 < 0 || $t233 + 4 > $__astroPHP_N) __oob($t233);
$t234 = ($l3 < (unpack('V', $__astroPHP_M, $t233)[1]));
if ($t234) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
break 8;
} while (false);
$t235 = $l0 + 16; if ($t235 < 0 || $t235 + 4 > $__astroPHP_N) __oob($t235);
$t236 = $l1 + 4; $t237 = ((unpack('V', $__astroPHP_M, $t235)[1]) + $l3) & 0xFFFFFFFF; if ($t236 < 0 || $t236 + 4 > $__astroPHP_N) __oob($t236);
$__astroPHP_M[$t236] = chr($t237 & 255); $__astroPHP_M[$t236 + 1] = chr(($t237 >> 8) & 255); $__astroPHP_M[$t236 + 2] = chr(($t237 >> 16) & 255); $__astroPHP_M[$t236 + 3] = chr(($t237 >> 24) & 255);
break 7;
} while (false);
do {
$t238 = $l1 + 4; if ($t238 < 0 || $t238 + 4 > $__astroPHP_N) __oob($t238);
$l1 = unpack('V', $__astroPHP_M, $t238)[1];
$t239 = $l1; if ($t239 < 0 || $t239 + 4 > $__astroPHP_N) __oob($t239);
$l3 = unpack('V', $__astroPHP_M, $t239)[1];
$t240 = ($l3 === 0);
if ($t240) { break 1; }
do {
$t241 = $l0 + 8; if ($t241 < 0 || $t241 + 4 > $__astroPHP_N) __oob($t241);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t241)[1])) & 0xFFFFFFFF;
$t242 = $l0 + 12; if ($t242 < 0 || $t242 + 4 > $__astroPHP_N) __oob($t242);
$t243 = ($l3 < (unpack('V', $__astroPHP_M, $t242)[1]));
if ($t243) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t244 = $l0 + 16; if ($t244 < 0 || $t244 + 4 > $__astroPHP_N) __oob($t244);
$t245 = $l1; $t246 = ((unpack('V', $__astroPHP_M, $t244)[1]) + $l3) & 0xFFFFFFFF; if ($t245 < 0 || $t245 + 4 > $__astroPHP_N) __oob($t245);
$__astroPHP_M[$t245] = chr($t246 & 255); $__astroPHP_M[$t245 + 1] = chr(($t246 >> 8) & 255); $__astroPHP_M[$t245 + 2] = chr(($t246 >> 16) & 255); $__astroPHP_M[$t245 + 3] = chr(($t246 >> 24) & 255);
} while (false);
C1029::f1029($l0, ($l1 + 8) & 0xFFFFFFFF);
$t247 = $l1 + 4; if ($t247 < 0 || $t247 + 4 > $__astroPHP_N) __oob($t247);
$l3 = unpack('V', $__astroPHP_M, $t247)[1];
$t248 = ($l3 === 0);
if ($t248) { break 6; }
do {
$t249 = $l0 + 8; if ($t249 < 0 || $t249 + 4 > $__astroPHP_N) __oob($t249);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t249)[1])) & 0xFFFFFFFF;
$t250 = $l0 + 12; if ($t250 < 0 || $t250 + 4 > $__astroPHP_N) __oob($t250);
$t251 = ($l3 < (unpack('V', $__astroPHP_M, $t250)[1]));
if ($t251) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
break 7;
} while (false);
$t252 = $l0 + 16; if ($t252 < 0 || $t252 + 4 > $__astroPHP_N) __oob($t252);
$t253 = $l1 + 4; $t254 = ((unpack('V', $__astroPHP_M, $t252)[1]) + $l3) & 0xFFFFFFFF; if ($t253 < 0 || $t253 + 4 > $__astroPHP_N) __oob($t253);
$__astroPHP_M[$t253] = chr($t254 & 255); $__astroPHP_M[$t253 + 1] = chr(($t254 >> 8) & 255); $__astroPHP_M[$t253 + 2] = chr(($t254 >> 16) & 255); $__astroPHP_M[$t253 + 3] = chr(($t254 >> 24) & 255);
break 6;
} while (false);
do {
$t255 = $l1 + 4; if ($t255 < 0 || $t255 + 4 > $__astroPHP_N) __oob($t255);
$l1 = unpack('V', $__astroPHP_M, $t255)[1];
$t256 = $l1; if ($t256 < 0 || $t256 + 4 > $__astroPHP_N) __oob($t256);
$l3 = unpack('V', $__astroPHP_M, $t256)[1];
$t257 = ($l3 === 0);
if ($t257) { break 1; }
do {
$t258 = $l0 + 8; if ($t258 < 0 || $t258 + 4 > $__astroPHP_N) __oob($t258);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t258)[1])) & 0xFFFFFFFF;
$t259 = $l0 + 12; if ($t259 < 0 || $t259 + 4 > $__astroPHP_N) __oob($t259);
$t260 = ($l3 < (unpack('V', $__astroPHP_M, $t259)[1]));
if ($t260) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t261 = $l0 + 16; if ($t261 < 0 || $t261 + 4 > $__astroPHP_N) __oob($t261);
$t262 = $l1; $t263 = ((unpack('V', $__astroPHP_M, $t261)[1]) + $l3) & 0xFFFFFFFF; if ($t262 < 0 || $t262 + 4 > $__astroPHP_N) __oob($t262);
$__astroPHP_M[$t262] = chr($t263 & 255); $__astroPHP_M[$t262 + 1] = chr(($t263 >> 8) & 255); $__astroPHP_M[$t262 + 2] = chr(($t263 >> 16) & 255); $__astroPHP_M[$t262 + 3] = chr(($t263 >> 24) & 255);
} while (false);
C1058::f1058($l0, $l1);
$t264 = $l1 + 4; if ($t264 < 0 || $t264 + 4 > $__astroPHP_N) __oob($t264);
$l3 = unpack('V', $__astroPHP_M, $t264)[1];
$t265 = ($l3 === 0);
if ($t265) { break 5; }
do {
$t266 = $l0 + 8; if ($t266 < 0 || $t266 + 4 > $__astroPHP_N) __oob($t266);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t266)[1])) & 0xFFFFFFFF;
$t267 = $l0 + 12; if ($t267 < 0 || $t267 + 4 > $__astroPHP_N) __oob($t267);
$t268 = ($l3 < (unpack('V', $__astroPHP_M, $t267)[1]));
if ($t268) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
break 6;
} while (false);
$t269 = $l0 + 16; if ($t269 < 0 || $t269 + 4 > $__astroPHP_N) __oob($t269);
$t270 = $l1 + 4; $t271 = ((unpack('V', $__astroPHP_M, $t269)[1]) + $l3) & 0xFFFFFFFF; if ($t270 < 0 || $t270 + 4 > $__astroPHP_N) __oob($t270);
$__astroPHP_M[$t270] = chr($t271 & 255); $__astroPHP_M[$t270 + 1] = chr(($t271 >> 8) & 255); $__astroPHP_M[$t270 + 2] = chr(($t271 >> 16) & 255); $__astroPHP_M[$t270 + 3] = chr(($t271 >> 24) & 255);
break 5;
} while (false);
do {
$t272 = $l1 + 4; if ($t272 < 0 || $t272 + 4 > $__astroPHP_N) __oob($t272);
$l1 = unpack('V', $__astroPHP_M, $t272)[1];
$t273 = $l1; if ($t273 < 0 || $t273 + 4 > $__astroPHP_N) __oob($t273);
$l3 = unpack('V', $__astroPHP_M, $t273)[1];
$t274 = ($l3 === 0);
if ($t274) { break 1; }
do {
$t275 = $l0 + 8; if ($t275 < 0 || $t275 + 4 > $__astroPHP_N) __oob($t275);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t275)[1])) & 0xFFFFFFFF;
$t276 = $l0 + 12; if ($t276 < 0 || $t276 + 4 > $__astroPHP_N) __oob($t276);
$t277 = ($l3 < (unpack('V', $__astroPHP_M, $t276)[1]));
if ($t277) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t278 = $l0 + 16; if ($t278 < 0 || $t278 + 4 > $__astroPHP_N) __oob($t278);
$t279 = $l1; $t280 = ((unpack('V', $__astroPHP_M, $t278)[1]) + $l3) & 0xFFFFFFFF; if ($t279 < 0 || $t279 + 4 > $__astroPHP_N) __oob($t279);
$__astroPHP_M[$t279] = chr($t280 & 255); $__astroPHP_M[$t279 + 1] = chr(($t280 >> 8) & 255); $__astroPHP_M[$t279 + 2] = chr(($t280 >> 16) & 255); $__astroPHP_M[$t279 + 3] = chr(($t280 >> 24) & 255);
} while (false);
C1029::f1029($l0, ($l1 + 8) & 0xFFFFFFFF);
C1036::f1036($l0, ($l1 + 16) & 0xFFFFFFFF);
$t281 = $l1 + 4; if ($t281 < 0 || $t281 + 4 > $__astroPHP_N) __oob($t281);
$l3 = unpack('V', $__astroPHP_M, $t281)[1];
$t282 = ($l3 === 0);
if ($t282) { break 4; }
do {
$t283 = $l0 + 8; if ($t283 < 0 || $t283 + 4 > $__astroPHP_N) __oob($t283);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t283)[1])) & 0xFFFFFFFF;
$t284 = $l0 + 12; if ($t284 < 0 || $t284 + 4 > $__astroPHP_N) __oob($t284);
$t285 = ($l3 < (unpack('V', $__astroPHP_M, $t284)[1]));
if ($t285) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
break 5;
} while (false);
$t286 = $l0 + 16; if ($t286 < 0 || $t286 + 4 > $__astroPHP_N) __oob($t286);
$t287 = $l1 + 4; $t288 = ((unpack('V', $__astroPHP_M, $t286)[1]) + $l3) & 0xFFFFFFFF; if ($t287 < 0 || $t287 + 4 > $__astroPHP_N) __oob($t287);
$__astroPHP_M[$t287] = chr($t288 & 255); $__astroPHP_M[$t287 + 1] = chr(($t288 >> 8) & 255); $__astroPHP_M[$t287 + 2] = chr(($t288 >> 16) & 255); $__astroPHP_M[$t287 + 3] = chr(($t288 >> 24) & 255);
break 4;
} while (false);
do {
$t289 = $l1 + 4; if ($t289 < 0 || $t289 + 4 > $__astroPHP_N) __oob($t289);
$l1 = unpack('V', $__astroPHP_M, $t289)[1];
$t290 = $l1; if ($t290 < 0 || $t290 + 4 > $__astroPHP_N) __oob($t290);
$l3 = unpack('V', $__astroPHP_M, $t290)[1];
$t291 = ($l3 === 0);
if ($t291) { break 1; }
do {
$t292 = $l0 + 8; if ($t292 < 0 || $t292 + 4 > $__astroPHP_N) __oob($t292);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t292)[1])) & 0xFFFFFFFF;
$t293 = $l0 + 12; if ($t293 < 0 || $t293 + 4 > $__astroPHP_N) __oob($t293);
$t294 = ($l3 < (unpack('V', $__astroPHP_M, $t293)[1]));
if ($t294) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t295 = $l0 + 16; if ($t295 < 0 || $t295 + 4 > $__astroPHP_N) __oob($t295);
$t296 = $l1; $t297 = ((unpack('V', $__astroPHP_M, $t295)[1]) + $l3) & 0xFFFFFFFF; if ($t296 < 0 || $t296 + 4 > $__astroPHP_N) __oob($t296);
$__astroPHP_M[$t296] = chr($t297 & 255); $__astroPHP_M[$t296 + 1] = chr(($t297 >> 8) & 255); $__astroPHP_M[$t296 + 2] = chr(($t297 >> 16) & 255); $__astroPHP_M[$t296 + 3] = chr(($t297 >> 24) & 255);
} while (false);
C1029::f1029($l0, ($l1 + 8) & 0xFFFFFFFF);
C1036::f1036($l0, ($l1 + 16) & 0xFFFFFFFF);
$t298 = $l1 + 4; if ($t298 < 0 || $t298 + 4 > $__astroPHP_N) __oob($t298);
$l3 = unpack('V', $__astroPHP_M, $t298)[1];
$t299 = ($l3 === 0);
if ($t299) { break 3; }
do {
$t300 = $l0 + 8; if ($t300 < 0 || $t300 + 4 > $__astroPHP_N) __oob($t300);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t300)[1])) & 0xFFFFFFFF;
$t301 = $l0 + 12; if ($t301 < 0 || $t301 + 4 > $__astroPHP_N) __oob($t301);
$t302 = ($l3 < (unpack('V', $__astroPHP_M, $t301)[1]));
if ($t302) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
break 4;
} while (false);
$t303 = $l0 + 16; if ($t303 < 0 || $t303 + 4 > $__astroPHP_N) __oob($t303);
$t304 = $l1 + 4; $t305 = ((unpack('V', $__astroPHP_M, $t303)[1]) + $l3) & 0xFFFFFFFF; if ($t304 < 0 || $t304 + 4 > $__astroPHP_N) __oob($t304);
$__astroPHP_M[$t304] = chr($t305 & 255); $__astroPHP_M[$t304 + 1] = chr(($t305 >> 8) & 255); $__astroPHP_M[$t304 + 2] = chr(($t305 >> 16) & 255); $__astroPHP_M[$t304 + 3] = chr(($t305 >> 24) & 255);
break 3;
} while (false);
$t306 = (((($l3 + 4294967255) & 0xFFFFFFFF) & 255) <= 246);
if ($t306) { break 3; }
C1059::f1059($l0, $l1);
break 2;
} while (false);
$t307 = ($l3 <= 63);
if ($t307) { break 3; }
C1060::f1060($l0, $l1);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
C1902::f1902(1110860);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1902::f1902(1110860);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
